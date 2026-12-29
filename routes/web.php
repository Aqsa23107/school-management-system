<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FeeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SchoolClassController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard & Profile (accessible to all authenticated users)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Read-only overview routes allowed for regular users
    Route::get('/students', [StudentController::class, 'index'])->name('students.index');
    Route::get('/teachers', [TeacherController::class, 'index'])->name('teachers.index');
    Route::get('/classes', [SchoolClassController::class, 'index'])->name('classes.index');
    Route::get('/fees', [FeeController::class, 'index'])->name('fees.index');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    // Admin-only management routes
    Route::middleware('admin')->group(function () {
        // User Management
        Route::resource('users', UserController::class)->except(['show']);

        // Student CRUD & Admission Form
        Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
        Route::post('/students', [StudentController::class, 'store'])->name('students.store');
        Route::get('/students/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');
        Route::put('/students/{student}', [StudentController::class, 'update'])->name('students.update');
        Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');
        Route::get('/students/{student}/admission-form', [StudentController::class, 'admissionForm'])->name('students.admission-form');
        Route::get('/students/{student}/admission-pdf', [StudentController::class, 'admissionPdf'])->name('students.admission-pdf');

        // Teacher CRUD
        Route::get('/teachers/create', [TeacherController::class, 'create'])->name('teachers.create');
        Route::post('/teachers', [TeacherController::class, 'store'])->name('teachers.store');
        Route::get('/teachers/{teacher}/edit', [TeacherController::class, 'edit'])->name('teachers.edit');
        Route::put('/teachers/{teacher}', [TeacherController::class, 'update'])->name('teachers.update');
        Route::delete('/teachers/{teacher}', [TeacherController::class, 'destroy'])->name('teachers.destroy');

        // Classes CRUD & Student Promotion
        Route::get('/classes/create', [SchoolClassController::class, 'create'])->name('classes.create');
        Route::post('/classes', [SchoolClassController::class, 'store'])->name('classes.store');
        Route::get('/classes/{schoolClass}/edit', [SchoolClassController::class, 'edit'])->name('classes.edit');
        Route::put('/classes/{schoolClass}', [SchoolClassController::class, 'update'])->name('classes.update');
        Route::delete('/classes/{schoolClass}', [SchoolClassController::class, 'destroy'])->name('classes.destroy');
        Route::post('/classes/{schoolClass}/promote', [SchoolClassController::class, 'promote'])->name('classes.promote');

        // Fee Management CRUD & Receipt
        Route::get('/fees/create', [FeeController::class, 'create'])->name('fees.create');
        Route::post('/fees', [FeeController::class, 'store'])->name('fees.store');
        Route::post('/fees/generate-monthly', [FeeController::class, 'generateMonthly'])->name('fees.generate-monthly');
        Route::get('/fees/{fee}/edit', [FeeController::class, 'edit'])->name('fees.edit');
        Route::put('/fees/{fee}', [FeeController::class, 'update'])->name('fees.update');
        Route::delete('/fees/{fee}', [FeeController::class, 'destroy'])->name('fees.destroy');
        Route::post('/fees/{fee}/payments', [FeeController::class, 'addPayment'])->name('fees.payments.store');
        Route::get('/fees/{fee}/receipt', [FeeController::class, 'receipt'])->name('fees.receipt');
        Route::get('/fees/{fee}/receipt-pdf', [FeeController::class, 'receiptPdf'])->name('fees.receipt-pdf');

        // Reports Print & PDF
        Route::get('/reports/print', [ReportController::class, 'print'])->name('reports.print');
        Route::get('/reports/pdf', [ReportController::class, 'pdf'])->name('reports.pdf');
    });

    // Detail pages (accessible to authenticated users, placed after /create routes)
    Route::get('/students/{student}', [StudentController::class, 'show'])->name('students.show');
    Route::get('/teachers/{teacher}', [TeacherController::class, 'show'])->name('teachers.show');
    Route::get('/classes/{schoolClass}', [SchoolClassController::class, 'show'])->name('classes.show');
    Route::get('/fees/{fee}', [FeeController::class, 'show'])->name('fees.show');
});
