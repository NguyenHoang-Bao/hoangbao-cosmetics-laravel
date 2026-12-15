<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Chat\ChatService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function __construct(protected readonly ChatService $chat)
    {
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Đăng nhập bằng Tên đăng nhập / Email / Số điện thoại + mật khẩu.
     * Sau khi đăng nhập chuyển trang theo role:
     *   customer -> trang trước đó (hoặc Trang chủ)
     *   staff    -> /staff
     *   admin    -> /admin (nếu Phúc đã có route) hoặc /staff
     */
    public function login(Request $request)
    {
        $data = $request->validate([
            'login'    => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ], [
            'login.required'    => 'Vui lòng nhập tên đăng nhập, email hoặc số điện thoại.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
        ]);

        $login = trim($data['login']);
        $field = filter_var($login, FILTER_VALIDATE_EMAIL)
            ? 'email'
            : (preg_match('/^0\d{8,10}$/', $login) ? 'phone' : 'username');

        $user = User::where($field, $login)->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return back()->withInput($request->only('login'))
                ->withErrors(['login' => 'Thông tin đăng nhập hoặc mật khẩu không đúng.']);
        }

        if ($user->isBlocked()) {
            return back()->withInput($request->only('login'))
                ->withErrors(['login' => 'Tài khoản đã bị khóa. Vui lòng liên hệ cửa hàng.']);
        }

        Auth::login($user, $request->boolean('remember'));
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

    public function showRegister()
    {
        return view('auth.register');
    }

    /** Đăng ký chỉ tạo tài khoản role customer (Staff do Admin tạo) */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'phone'    => ['required', 'regex:/^0\d{9}$/', Rule::unique('users', 'phone')],
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required'      => 'Vui lòng nhập họ tên.',
            'phone.required'     => 'Vui lòng nhập số điện thoại.',
            'phone.regex'        => 'Số điện thoại gồm 10 số, bắt đầu bằng 0.',
            'phone.unique'       => 'Số điện thoại này đã được đăng ký.',
            'email.required'     => 'Vui lòng nhập email.',
            'email.email'        => 'Email không hợp lệ.',
            'email.unique'       => 'Email này đã được đăng ký.',
            'password.required'  => 'Vui lòng nhập mật khẩu.',
            'password.min'       => 'Mật khẩu tối thiểu 6 ký tự.',
            'password.confirmed' => 'Mật khẩu nhập lại không khớp.',
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'username' => $this->makeUsername($data['email']),
            'email'    => $data['email'],
            'phone'    => $data['phone'],
            'password' => $data['password'],   // cast 'hashed' tự mã hóa bcrypt
            'role'     => User::ROLE_CUSTOMER,
            'status'   => 'active',
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        $this->chat->handleLogin($request, $user->id);

        return redirect()->intended(route('home'))->with('success', 'Đăng ký thành công! Chào mừng bạn đến với Shop Cosmetics.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $this->chat->forgetCurrentSession($request);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Đăng xuất thành công!');
    }

    /** username lấy từ phần trước @ của email, trùng thì thêm số */
    protected function makeUsername(string $email): string
    {
        $base = Str::slug(Str::before($email, '@'), '_') ?: 'khach';
        $username = $base;
        $i = 1;

        while (User::where('username', $username)->exists()) {
            $username = $base . '_' . $i++;
        }

        return $username;
    }
}
