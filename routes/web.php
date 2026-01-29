<?php
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;



// 1. "/" : Trả về view home
Route::get('/', function () {
    return view('home');
})->name('home');

// Nhóm các route liên quan đến product
Route::prefix('product')->group(function () {

    // 2. "/product": Trả về view product.index
    Route::get('/', function () {
        return view('product.index');
    })->name('product.index'); // Đặt tên route để gọi ở yêu cầu sau

    // 3. "/product/add": Trả về view product.add
    // Lưu ý: Phải đặt route này TRƯỚC route {id} để tránh bị hiểu nhầm "add" là một id
    Route::get('/add', function () {
        return view('product.add');
    })->name('product.add');

    // 4. "/product/{id}": id kiểu chuỗi, giá trị mặc định 123
    // Vì route "/product" đã được định nghĩa riêng ở trên để về index,
    // nên route này sẽ chạy khi có id cụ thể.
    Route::get('/{id?}', function ($id = '123') {
        return "Chi tiết sản phẩm có ID: " . $id;
    });
});

// 5. "/sinhvien/{name}/{mssv}"
Route::get('/sinhvien/{name?}/{mssv?}', function ($name = 'Nguyen Duc Quang', $mssv = '0301467') {
    // Trả về View thay vì trả về chữ
    return view('sinhvien', ['name' => $name, 'mssv' => $mssv]);
});

// 6. "/banco/{n}": Hiển thị bàn cờ vua n*n
Route::get('/banco/{n}', function ($n) {
    return view('banco', ['n' => $n]);
});

// 7. Route Fallback: Trả về trang error.404 khi không tìm thấy route
Route::fallback(function () {
    return view('error.404');
});

Route::prefix('product')->group(function () {
    
    // 1. Sửa Route hiển thị danh sách (Lấy dữ liệu từ Session ra)
    Route::get('/', function () {
        // Lấy danh sách sản phẩm từ Session, nếu chưa có thì lấy mảng rỗng []
        $products = session()->get('products', []); 
        return view('product.index', ['products' => $products]);
    })->name('product.index');
    
    // 2. Route hiển thị form thêm mới (Giữ nguyên)
    Route::get('/add', function () {
        return view('product.add');
    })->name('product.add');

    // 3. THÊM MỚI: Route xử lý khi bấm nút "Lưu" (Phương thức POST)
    Route::post('/add', function (Request $request) {
        // Lấy tên sản phẩm người dùng nhập
        $name = $request->input('name');

        // Lấy danh sách cũ ra
        $products = session()->get('products', []);
        
        // Thêm sản phẩm mới vào danh sách
        $products[] = $name;

        // Lưu lại danh sách mới vào Session
        session()->put('products', $products);

        // Quay về trang danh sách
        return redirect()->route('product.index');
    })->name('product.store'); // Đặt tên route xử lý lưu là store

    // ... Route {id} cũ giữ nguyên ...
});

// COMMIT 1: Route Đăng ký
Route::get('/signin', [AuthController::class, 'signIn'])->name('auth.signin');
Route::post('/signin', [AuthController::class, 'checkSignIn'])->name('auth.check');
Route::get('/logout', [AuthController::class, 'logout'])->name('auth.logout');




// --- COMMIT 2: MIDDLEWARE CHECK TUỔI ---

// 1. Route hiển thị form nhập tuổi
Route::get('/nhap-tuoi', function () {
    return view('auth.input_age');
})->name('age.input');

// 2. Route xử lý lưu tuổi vào Session
Route::post('/nhap-tuoi', function (Request $request) {
    // Lấy tuổi từ form
    $age = $request->input('age');
    
    // Lưu vào Session
    session(['age' => $age]);
    
    // Chuyển hướng đến trang Admin để test middleware ngay
    return redirect()->route('admin.page');
})->name('age.store');

// 3. Route ADMIN (Được bảo vệ bởi Middleware 'check.age')
Route::get('/admin', function () {
    $age = session('age');
    return view('admin_dashboard', ['age' => $age]); // Bạn có thể return chữ cũng được, nhưng view đẹp hơn
})->middleware('check.age')->name('admin.page');