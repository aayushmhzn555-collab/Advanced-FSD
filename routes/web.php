
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

});

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Workshop 5: Course search
    Route::get('/courses/search', [CourseController::class, 'search'])
        ->name('courses.search');

    // Workshop 5: Student search and pagination
    Route::get('/students/data', [StudentController::class, 'data'])
        ->name('students.data');

    // Existing CRUD routes
    Route::resource('courses', CourseController::class);
    Route::resource('students', StudentController::class);

});
