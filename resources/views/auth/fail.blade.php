@extends('layouts.app')

@section('title', 'Đăng ký thất bại')

@section('content')
    <div style="text-align: center; margin-top: 50px;">
        <div style="font-size: 50px; margin-bottom: 20px;">⚠️</div>

        <h1 style="color: #e74c3c;">Đăng ký thất bại!</h1>
        <p style="font-size: 18px; color: #555;">{{ $error }}</p>
        
        <br><br>
        
        <a href="{{ route('auth.signin') }}" style="margin-right: 15px;">
            <button style="background-color: #f1c40f; color: #333;">
                ↻ Thử lại
            </button>
        </a>

        <a href="{{ route('home') }}">
            <button style="background-color: #3498db;">
                🏠 Quay về Trang chủ
            </button>
        </a>
    </div>
@endsection