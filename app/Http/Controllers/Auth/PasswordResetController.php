<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ShopMailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

/**
 * Luồng Quên mật khẩu & Đặt lại mật khẩu qua email (SMTP).
 * Token được lưu dạng băm trong bảng password_reset_tokens qua Password broker của Laravel.
 */
class PasswordResetController extends Controller
{
    public function __construct(private readonly ShopMailService $mailer)
    {
    }

    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ], [
            'email.required' => 'Vui lòng nhập địa chỉ email đã đăng ký.',
            'email.email'    => 'Địa chỉ email không hợp lệ.',
        ]);

        $email = mb_strtolower(trim($data['email']));
        $user  = User::where('email', $email)->first();

        if ($user && ! $user->isBlocked()) {
            $token         = Password::broker()->createToken($user);
            $expireMinutes = (int) config('auth.passwords.users.expire', 60);
            $resetUrl      = route('password.reset', [
                'token' => $token,
                'email' => $user->email,
            ]);

            $sent = $this->mailer->sendPasswordReset($user, $resetUrl, $expireMinutes);

            if (! $sent) {
                return back()
                    ->withInput($request->only('email'))
                    ->withErrors([
                        'email' => 'Hệ thống gửi email đang tạm gián đoạn. Vui lòng thử lại sau ít phút hoặc liên hệ hotline.',
                    ]);
            }
        }

        // Trả thông báo trung tính để tránh lộ email nào đang tồn tại trong hệ thống
        return back()->with(
            'success',
            'Nếu email đã đăng ký trong hệ thống, chúng tôi đã gửi liên kết đặt lại mật khẩu. Vui lòng kiểm tra hộp thư (kể cả mục Spam).'
        );
    }

    public function showResetForm(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => (string) $request->query('email', ''),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $data = $request->validate([
            'token'    => ['required', 'string'],
            'email'    => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'token.required'     => 'Thiếu mã xác thực đặt lại mật khẩu.',
            'email.required'     => 'Vui lòng nhập địa chỉ email.',
            'email.email'        => 'Địa chỉ email không hợp lệ.',
            'password.required'  => 'Vui lòng nhập mật khẩu mới.',
            'password.min'       => 'Mật khẩu mới tối thiểu 6 ký tự.',
            'password.confirmed' => 'Mật khẩu nhập lại không khớp.',
        ]);

        $email = mb_strtolower(trim($data['email']));
        $existingUser = User::where('email', $email)->first();

        if ($existingUser && $existingUser->isBlocked()) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Tài khoản đã bị khóa. Vui lòng liên hệ cửa hàng.']);
        }

        $status = Password::broker()->reset(
            [
                'token'                 => $data['token'],
                'email'                 => $email,
                'password'              => $data['password'],
                'password_confirmation' => $request->input('password_confirmation'),
            ],
            function (User $user, string $password): void {
                $user->forceFill([
                    'password'       => $password, // cast 'hashed' tự băm bcrypt
                    'remember_token' => Str::random(60),
                ])->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('login')
                ->with('success', 'Đặt lại mật khẩu thành công! Bạn có thể đăng nhập bằng mật khẩu mới.');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors([
                'email' => 'Liên kết đặt lại mật khẩu không hợp lệ hoặc đã hết hạn. Vui lòng yêu cầu gửi lại.',
            ]);
    }
}
