@extends('layouts.app')

@section('title', 'Bàn cờ vua')

@section('content')
    <div style="text-align: center;">
        <h1>Bàn cờ vua kích thước {{ $n }} x {{ $n }}</h1>
        <p>Mô phỏng bàn cờ với vòng lặp Blade</p>
    </div>

    <table class="chessboard">
        @for ($i = 0; $i < $n; $i++)
            <tr>
                @for ($j = 0; $j < $n; $j++)
                    @php
                        $class = ($i + $j) % 2 == 0 ? 'white' : 'black';
                    @endphp
                    <td class="{{ $class }}">
                        <span style="opacity: 0.5; font-size: 10px;">{{ $i }},{{ $j }}</span>
                    </td>
                @endfor
            </tr>
        @endfor
    </table>

    <div style="text-align: center; margin-top: 20px;">
        <a href="{{ route('home') }}">Quay về trang chủ</a>
    </div>
@endsection