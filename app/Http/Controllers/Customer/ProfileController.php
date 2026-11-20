<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = auth()->user();

        $stats = [
            'orders'    => Order::where('user_id', $user->id)->count(),
            'completed' => Order::where('user_id', $user->id)->where('status', 'completed')->count(),
            'spent'     => (int) Order::where('user_id', $user->id)->where('status', 'completed')->sum('total_amount'),
        ];

        $recentOrders = Order::where('user_id', $user->id)->latest()->take(3)->get();

        return view('customer.profile.edit', compact('user', 'stats', 'recentOrders'));
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['required', 'regex:/^0\d{9}$/', Rule::unique('users', 'phone')->ignore($user->id)],
        ], [
            'name.required'  => 'Vui lòng nhập họ tên.',
            'email.unique'   => 'Email này đã có người dùng.',
            'phone.regex'    => 'Số điện thoại gồm 10 số, bắt đầu bằng 0.',
            'phone.unique'   => 'Số điện thoại này đã có người dùng.',
        ]);

        $user->update($data);

        return back()->with('success', 'Đã cập nhật thông tin cá nhân.');
    }

    public function password(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'current_password.current_password' => 'Mật khẩu hiện tại không đúng.',
            'password.min'       => 'Mật khẩu mới tối thiểu 6 ký tự.',
            'password.confirmed' => 'Mật khẩu nhập lại không khớp.',
        ]);

        $request->user()->update(['password' => $request->input('password')]);

        return back()->with('success', 'Đã đổi mật khẩu.');
    }
}
