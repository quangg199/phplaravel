@extends('layouts.app')

@section('title', 'Thành công')

@section('content')
    <div style="text-align: center; margin-top: 50px;">
        <h1 style="color: #27ae60;">🎉 Đăng ký thành công!</h1>
        <p>Chào mừng bạn đã gia nhập hệ thống.</p>
        
        <br>
        
        <a href="{{ route('home') }}">
            <button style="background-color: #3498db; padding: 10px 20px;">
                ⬅ Quay về Trang chủ
            </button>
        </a>
    </div>
@endsection