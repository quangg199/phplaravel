@extends('layouts.app')

@section('title', 'Trang Chủ')

@section('content')
    <h1>Chào mừng đến với Website</h1>
    <p>Bài tập thực hành Laravel Framework - Deadline 22/1/26.</p>
    <br>
    <a href="{{ route('product.index') }}">
        <button>Xem danh sách sản phẩm</button>
    </a>
    <a href="/banco/8" style="margin-left: 10px;">
        <button style="background-color: #8e44ad;">Xem Bàn cờ vua</button>
    </a>
@endsection