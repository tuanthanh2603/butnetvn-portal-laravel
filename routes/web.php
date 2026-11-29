<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Middleware\RequireAdminLicense;

Route::inertia('/', 'Home')->name('home');

Route::prefix('san-pham')->name('products.')->group(function () {
    Route::redirect('/', '/san-pham/ung-dung-web')->name('index');
    Route::inertia('/ung-dung-web', 'SanPham/UngDungWeb')->name('web');
    Route::inertia('/phan-mem-desktop', 'SanPham/PhanMemDesktop')->name('desktop');
    Route::inertia('/tool-tien-ich', 'SanPham/ToolTienIch')->name('tools');
});

Route::get('/admin/license', fn () => inertia('Admin/License'))->name('admin.license');
Route::post('/admin/license', function (Request $request) {
    $request->validate(['license' => ['required', 'string', 'max:255']]);
    $license = (string) config('services.admin_license');

    if ($license === '' || ! hash_equals($license, $request->string('license')->toString())) {
        return back()->withErrors(['license' => 'License không hợp lệ. Vui lòng kiểm tra và thử lại.']);
    }

    $request->session()->regenerate();
    $request->session()->put('admin_license_verified', true);
    return redirect()->route('admin.dashboard');
})->name('admin.license.verify');

Route::prefix('admin')->name('admin.')->middleware(RequireAdminLicense::class)->group(function () {
    Route::inertia('/', 'Admin/Dashboard')->name('dashboard');
    Route::inertia('/users', 'Admin/Users/Index')->name('users.index');
    Route::inertia('/products', 'Admin/Products/Index')->name('products.index');
    Route::inertia('/settings', 'Admin/Settings/Index')->name('settings.index');
    Route::inertia('/general-license', 'Admin/GeneralLicense/Index')->name('general-license.index');
});

Route::prefix('user')->name('user.')->group(function () {
    Route::inertia('/', 'User/Dashboard')->name('dashboard');
    Route::inertia('/profile', 'User/Profile')->name('profile');
    Route::inertia('/support', 'User/Support')->name('support');
});
