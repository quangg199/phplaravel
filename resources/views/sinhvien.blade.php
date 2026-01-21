@extends('layouts.app')

@section('title', 'Thông tin sinh viên')

@section('content')
    <div style="text-align: center;">
        <h1>Thông tin sinh viên thực hiện</h1>
        
        <div style="background: #f9f9f9; padding: 20px; border-radius: 8px; border: 1px solid #ddd; display: inline-block; text-align: left; margin-top: 20px;">
            <p><strong>Họ và tên:</strong> {{ $name }}</p>
            <p><strong>Mã số sinh viên:</strong> <span style="color: red; font-weight: bold;">{{ $mssv }}</span></p>
            <p><strong>Lớp:</strong> 67PM2</p>
        </div>

        <div style="margin-top: 30px;">
            <a href="{{ route('home') }}">
                <button>Quay về trang chủ</button>
            </a>
        </div>
    </div>
@endsection