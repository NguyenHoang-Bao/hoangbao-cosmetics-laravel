<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

/**
 * Đăng nhập bằng Google / Facebook (OAuth qua laravel/socialite).
 * Kế thừa AuthController để dùng lại hàm makeUsername().
 *
 * Không thêm cột vào bảng users: tài khoản tạo từ mạng xã hội có mật khẩu sinh từ
 * APP_KEY + id Google/Facebook, nhờ đó lần sau nhận ra đúng chủ tài khoản.
 */
class SocialAuthController extends AuthController
{
    private const PROVIDERS = ['google' => 'Google', 'facebook' => 'Facebook'];

    /** Đã điền Client ID và Secret trong .env chưa */
    public static function isConfigured(string $provider): bool
    {
        return filled(config("services.$provider.client_id"))
            && filled(config("services.$provider.client_secret"));
    }

    /** Bước 1: chuyển người dùng sang trang đăng nhập của Google / Facebook */
    public function redirect(string $provider)
    {
        if (!self::isConfigured($provider)) {
            return $this->fail('Tính năng đang phát triển');
        }

        return $this->driver($provider)->redirect();
    }

    /** Bước 2: Google / Facebook gọi ngược về đây sau khi người dùng đồng ý */
    public function callback(Request $request, string $provider)
    {
        if (!self::isConfigured($provider)) {
            return $this->fail('Tính năng đang phát triển');
        }

        $label = self::PROVIDERS[$provider];

        // Người dùng bấm "Hủy" ở trang của Google / Facebook
        if ($request->has('error')) {
            return $this->fail("Bạn đã hủy đăng nhập bằng $label.");
        }

        try {
            $social = $this->driver($provider)->user();
        } catch (\Throwable $e) {
            report($e); // ghi vào storage/logs để tìm nguyên nhân

            return $this->fail("Đăng nhập bằng $label không thành công. Vui lòng thử lại.");
        }

        $email = $social->getEmail();

        if (blank($email)) {
            return $this->fail("$label không cung cấp email nên không thể đăng nhập. Vui lòng đăng ký bằng email.");
        }

        if ($provider === 'google' && !filter_var($social->getRaw()['email_verified'] ?? false, FILTER_VALIDATE_BOOLEAN)) {
            return $this->fail('Email Google này chưa được xác minh.');
        }

        $secret = hash_hmac('sha256', $provider . '|' . $social->getId(), config('app.key'));
        $user   = User::where('email', $email)->first();

        if ($user) {
            // Google đã xác minh chủ sở hữu email nên mọi tài khoản có sẵn email
            // (kể cả admin / nhân viên) được đăng nhập bằng Google.
            // Facebook không xác minh email nên vẫn chỉ cho customer dùng tài khoản do Facebook tạo ra.
            if ($provider !== 'google') {
                if (!$user->isCustomer()) {
                    return $this->fail('Tài khoản quản trị / nhân viên vui lòng đăng nhập bằng mật khẩu.');
                }

                if (!Hash::check($secret, $user->password)) {
                    return $this->fail('Email này đã có tài khoản. Vui lòng đăng nhập bằng mật khẩu.');
                }
            }

            if ($user->isBlocked()) {
                return $this->fail('Tài khoản đã bị khóa. Vui lòng liên hệ cửa hàng.');
            }
        } else {
            $user = User::create([
                'name'     => Str::limit($social->getName() ?: Str::before($email, '@'), 250, ''),
                'username' => $this->makeUsername($email),
                'email'    => $email,
                'password' => $secret, // cast 'hashed' tự mã hóa bcrypt
                'role'     => User::ROLE_CUSTOMER,
                'status'   => 'active',
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();
        $this->chat->handleLogin($request, $user->id);

        $welcome = 'Xin chào ' . $user->name . '!';

        if ($user->isCustomer()) {
            return redirect()->intended(route('home'))->with('success', $welcome);
        }

        // Staff / Admin không quay lại trang khách mà vào khu vực quản lý
        $request->session()->forget('url.intended');

        return redirect($user->homeRoute())->with('success', $welcome);
    }

    private function driver(string $provider)
    {
        // Không khai báo địa chỉ callback trong .env thì lấy theo địa chỉ đang truy cập
        if (blank(config("services.$provider.redirect"))) {
            config(["services.$provider.redirect" => route('social.callback', $provider)]);
        }

        return Socialite::driver($provider);
    }

    private function fail(string $message)
    {
        return redirect()->route('login')->withErrors(['login' => $message]);
    }
}
