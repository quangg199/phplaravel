@extends('layouts.app')

@section('title', 'Trang Chủ')

@section('content')
    @if(session('user_name'))
        <div style="background-color: #dff9fb; padding: 15px; border-left: 5px solid #22a6b3; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h3 style="margin: 0; color: #30336b;">Xin chào, {{ session('user_name') }}!</h3>
                <p style="margin: 5px 0 0 0;">MSSV: <strong>{{ session('user_mssv') }}</strong></p>
            </div>
            <div>
                <a href="{{ route('auth.logout') }}">
                    <button style="background-color: #e74c3c; border: none; color: white; padding: 8px 15px; border-radius: 4px; cursor: pointer;">
                        Đăng xuất ➜
                    </button>
                </a>
            </div>
        </div>
    @endif

    <h1>Chào mừng đến với Website</h1>
    <p>Bài tập thực hành Laravel Framework - Deadline 29/1/26.</p>
    <br>
    
    <a href="{{ route('product.index') }}">
        <button>Xem danh sách sản phẩm</button>
    </a>

    <a href="/banco/8" style="margin-left: 10px;">
        <button style="background-color: #8e44ad;">Xem Bàn cờ vua</button>
    </a>

    @if(!session('user_name'))
        <a href="{{ route('auth.signin') }}" style="margin-left: 10px;">
            <button style="background-color: #27ae60;">Đăng ký tài khoản</button>
        </a>
    @endif

    <a href="{{ route('age.input') }}" style="margin-left: 10px;">
        <button style="background-color: #e67e22;">🔐 Test Middleware (Admin 18+)</button>
    </a>

@endsection