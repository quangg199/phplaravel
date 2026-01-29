<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    // 1. Hiển thị form đăng ký
    public function signIn()
    {
        return view('auth.signin');
    }

    // 2. Xử lý kiểm tra đăng ký
    public function checkSignIn(Request $request)
    {
        $username = $request->input('username');
        $password = $request->input('password');
        $repass   = $request->input('repass');
        $mssv     = $request->input('mssv');

        // Thông tin chuẩn
        $validName = 'Quangnd';
        $validMSSV = '0301467';

        // --- KIỂM TRA LOGIC ---

        // 1. Kiểm tra mật khẩu
        if ($password !== $repass) {
            // Trả về View Fail kèm thông báo lỗi
            return view('auth.fail', ['error' => 'Mật khẩu nhập lại không khớp!']);
        }

        // 2. Kiểm tra thông tin sinh viên
        if ($username !== $validName || $mssv !== $validMSSV) {
             // Trả về View Fail kèm thông báo lỗi
            return view('auth.fail', ['error' => 'Sai tên đăng nhập hoặc MSSV!']);
        }

        // --- NẾU THÀNH CÔNG ---
        session([
            'user_name' => $username,
            'user_mssv' => $mssv
        ]);

        return view('auth.success');
    }

    // 3. Hàm xử lý Đăng xuất
    public function logout()
    {
        // Xóa thông tin user trong Session
        session()->forget(['user_name', 'user_mssv']);
        
        // Quay về trang chủ
        return redirect()->route('home');
    }
}