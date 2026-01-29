@extends('layouts.app')

@section('title', 'Xác minh độ tuổi')

@section('content')
    <div style="max-width: 400px; margin: 50px auto; text-align: center; border: 1px solid #ddd; padding: 20px; border-radius: 8px;">
        <h2 style="color: #2c3e50;">Xác Minh Độ Tuổi</h2>
        <p>Trang Admin yêu cầu bạn phải trên 18 tuổi.</p>

        <form action="{{ route('age.store') }}" method="POST">
            @csrf
            <div style="margin-bottom: 20px;">
                <input type="number" name="age" placeholder="Nhập số tuổi của bạn..." required 
                       style="padding: 10px; width: 80%; border-radius: 4px; border: 1px solid #ccc;">
            </div>
            
            <button type="submit" style="background-color: #3498db; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;">
                Xác nhận
            </button>
        </form>

        <br>
        <a href="{{ route('home') }}" style="color: #888; text-decoration: none;">← Quay về trang chủ</a>
    </div>
@endsection