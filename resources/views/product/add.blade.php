@extends('layouts.app')

@section('title', 'Thêm mới')

@section('content')
    <h1>Thêm Sản Phẩm Mới</h1>
    
    <form method="POST" action="{{ route('product.store') }}">
        
        @csrf 

        <div style="margin-bottom: 20px;">
            <label>Tên sản phẩm:</label>
            <input type="text" name="name" placeholder="Nhập tên sản phẩm..." required>
        </div>
        
        <button type="submit">Lưu sản phẩm</button>
        <a href="{{ route('product.index') }}" style="margin-left: 15px; color: #666;">Hủy bỏ</a>
    </form>
@endsection