<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/register',[AuthController::class,'showRegister'])->name('register');
Route::post('/register',[AuthController::class,'register']);
Route::get('/login',[AuthController::class,'showLogin'])->name('login');
Route::post('/login',[AuthController::class,'login']);
Route::get('/logout',[AuthController::class,'logout'])->middleware('auth');

Route::get('/dashboard',function(){
    if(auth()->user()->role === 'teacher') return view('dashboard.teacher');
    return view('dashboard.student');
})->middleware('auth');

Route::middleware(['auth','isTeacher'])->group(function(){
    Route::resource('courses', CourseController::class);
    Route::get('courses/{id}/students', [CourseController::class,'students']);
});

Route::middleware(['auth','isStudent'])->group(function(){
    Route::get('courses-list',[EnrollmentController::class,'list']);
    Route::get('enroll/{id}',[EnrollmentController::class,'enroll']);
    Route::get('unenroll/{id}',[EnrollmentController::class,'unenroll']);
    Route::get('my-courses',[EnrollmentController::class,'myCourses']);
});
