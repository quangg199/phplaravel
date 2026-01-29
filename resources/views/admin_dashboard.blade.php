@extends('layouts.app')
@section('content')
    <h1 style="color: green;">Chào mừng Admin!</h1>
    <p>Bạn đã truy cập thành công vì bạn {{ $age }} tuổi (>= 18).</p>
    <a href="{{ route('age.input') }}"><button>Nhập lại tuổi</button></a>
    <a href ="{{ route('home') }}" style="margin-left: 10px;">
        <button style="background-color: #3498db; padding: 8px 15px;">⬅ Quay về Trang chủ</button>
@endsection