@extends('layouts.app')

@section('title', 'Đăng Ký')

@section('content')
    <div style="max-width: 500px; margin: 0 auto;">
        <h1>Đăng Ký Tài Khoản</h1>
        
        <form action="{{ route('auth.check') }}" method="POST">
            @csrf <div style="margin-bottom: 15px;">
                <label>Username:</label>
                <input type="text" name="username" placeholder="Ví dụ: Quangnd" required>
            </div>

            <div style="margin-bottom: 15px;">
                <label>Password:</label>
                <input type="password" name="password" required>
            </div>

            <div style="margin-bottom: 15px;">
                <label>Re-Password (Nhập lại):</label>
                <input type="password" name="repass" required>
            </div>

            <div style="margin-bottom: 15px;">
                <label>MSSV:</label>
                <input type="text" name="mssv" placeholder="Nhập đúng MSSV của bạn" required>
            </div>

            <div style="margin-bottom: 15px;">
                <label>Lớp môn học:</label>
                <input type="text" name="lopmonhoc" placeholder="Ví dụ: 67PM2">
            </div>

            <div style="margin-bottom: 15px;">
                <label>Giới tính:</label>
                <select name="gioitinh" style="width: 100%; padding: 10px;">
                    <option value="nam">Nam</option>
                    <option value="nu">Nữ</option>
                </select>
            </div>

            <button type="submit">Sign In</button>
        </form>
    </div>
@endsection