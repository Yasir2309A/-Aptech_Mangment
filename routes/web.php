<?php



use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\AdminController;

 Route::view('/', 'main-layout')->name('home');


// Auth (custom)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// After login → role redirect
Route::get('/redirect-role', [AuthController::class, 'roleRedirect'])->middleware('auth')->name('redirect.role');


// Dashboards (role‑protected)
Route::middleware(['auth','role:admin'])->group(function(){
Route::get('/admin/home',[AdminController::class,'index'])->name('admin.home');
Route::resource('/admin/users', AdminController::class);
// Admin creates any user
});


Route::middleware(['auth','role:manager'])->group(function(){
Route::view('/manager/dashboard','dashboards.manager')->name('manager.dashboard');
});


Route::middleware(['auth','role:teacher'])->group(function(){
Route::view('/teacher/dashboard','dashboards.teacher')->name('teacher.dashboard');
});


Route::middleware(['auth','role:student'])->group(function(){
Route::view('/student/dashboard','dashboards.student')->name('student.dashboard');
});