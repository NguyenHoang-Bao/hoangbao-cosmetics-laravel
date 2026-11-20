<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /** Trang Về chúng tôi (thay cho mục Tin tức trên menu) */
    public function about()
    {
        return view('customer.about');
    }

    public function index()
    {
        return view('customer.contact');
    }

    /** Lưu form liên hệ vào bảng contacts (Admin xem ở hòm thư) */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'email'   => ['required', 'email', 'max:255'],
            'phone'   => ['nullable', 'regex:/^0\d{9}$/'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
        ], [
            'name.required'    => 'Vui lòng nhập họ tên.',
            'email.required'   => 'Vui lòng nhập email.',
            'email.email'      => 'Email không hợp lệ.',
            'phone.regex'      => 'Số điện thoại gồm 10 số, bắt đầu bằng 0.',
            'subject.required' => 'Vui lòng nhập tiêu đề.',
            'message.required' => 'Vui lòng nhập nội dung.',
        ]);

        Contact::create($data + ['status' => 'unread']);

        return redirect()->route('contact')
            ->with('success', 'Cảm ơn bạn! Hoàng Bảo Cosmetics đã nhận được lời nhắn và sẽ phản hồi sớm nhất.');
    }
}
