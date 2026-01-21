@extends('layouts.app')

@section('title', 'Sản phẩm')

@section('content')
    <h1>Danh sách sản phẩm</h1>
    
    <ul>
        <li>Laptop Gaming MSI (Sản phẩm mẫu)</li>
        <li>Bàn phím cơ Keychron (Sản phẩm mẫu)</li>
        <li>Chuột Logitech (Sản phẩm mẫu)</li>

        @if(session()->has('products'))
            @foreach (session('products') as $item)
                <li style="color: blue; font-weight: bold;">{{ $item }} (Mới thêm)</li>
            @endforeach
        @endif
    </ul>

    <div style="margin-top: 30px;">
        <a href="{{ route('product.add') }}">
            <button>+ Thêm sản phẩm mới</button>
        </a>
        <a href="{{ route('home') }}" style="margin-left: 10px; color: #666;">
            Quay lại trang chủ
        </a>
    </div>
@endsection