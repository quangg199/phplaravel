<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAge
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Lấy tuổi từ Session
        $age = session()->get('age');

        // 2. Kiểm tra logic
        // Nếu không có tuổi, hoặc không phải số, hoặc nhỏ hơn 18
        if (!$age || !is_numeric($age) || $age < 18) {
            
            // Cách 1: Trả về lỗi 403 Forbidden kèm thông báo (Theo đề bài)
            return response("<h1>Không được phép truy cập!</h1> <p>Tuổi của bạn ($age) không đủ điều kiện (phải >= 18).</p> <a href='".route('age.input')."'>Quay lại nhập tuổi</a>", 403);
            
            // Cách 2 (Nâng cao): Nếu chưa nhập thì đẩy về trang nhập
            // return redirect()->route('age.input')->with('error', 'Bạn chưa đủ tuổi hoặc chưa nhập tuổi!');
        }

        // 3. Nếu đủ tuổi thì cho đi tiếp
        return $next($request);
    }
}