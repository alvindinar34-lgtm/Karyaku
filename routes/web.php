<?php
use App\Http\Controllers\{AssignmentController, StudentAssignmentController, AuthController, HomeController, InteractionController, ReviewController, WorkController};
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/galeri', [HomeController::class, 'gallery'])->name('gallery');
Route::get('/karya/{work}', [HomeController::class, 'show'])->name('works.show');
Route::get('/profil/{user}', [HomeController::class, 'profile'])->name('profile');

Route::middleware('guest')->group(function () {
    Route::view('/masuk', 'auth.login')->name('login');
    Route::view('/daftar', 'auth.register')->name('register');
    Route::post('/masuk', [AuthController::class, 'login']);
    Route::post('/daftar', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', fn () => redirect()->route(auth()->user()->isGuru() ? 'guru.dashboard' : 'siswa.dashboard'))->name('dashboard');
    Route::post('/karya/{work}/like', [InteractionController::class, 'like'])->name('works.like');
    Route::post('/karya/{work}/komentar', [InteractionController::class, 'comment'])->name('works.comment');

    Route::middleware(EnsureRole::class . ':siswa')->prefix('siswa')->group(function () {
        Route::get('/dashboard', [WorkController::class, 'dashboard'])->name('siswa.dashboard');
        Route::get('/karya', [WorkController::class, 'index'])->name('works.index');
        Route::get('/upload', [WorkController::class, 'create'])->name('works.create');
        Route::post('/karya', [WorkController::class, 'store'])->name('works.store');
        Route::get('/karya/{work}/edit', [WorkController::class, 'edit'])->name('works.edit');
        Route::put('/karya/{work}', [WorkController::class, 'update'])->name('works.update');
        Route::delete('/karya/{work}', [WorkController::class, 'destroy'])->name('works.destroy');

        // Tugas dari guru
        Route::get('/tugas', [StudentAssignmentController::class, 'index'])->name('student.assignments.index');
        Route::get('/tugas/{assignment}', [StudentAssignmentController::class, 'show'])->name('student.assignments.show');
        Route::post('/tugas/{assignment}/kumpul', [StudentAssignmentController::class, 'submit'])->name('student.assignments.submit');
    });

    Route::middleware(EnsureRole::class . ':guru')->prefix('guru')->group(function () {
        Route::get('/dashboard', [ReviewController::class, 'dashboard'])->name('guru.dashboard');
        Route::get('/review/{work}', [ReviewController::class, 'show'])->name('guru.review');
        Route::post('/review/{work}', [ReviewController::class, 'decide'])->name('guru.decide');

        // Manajemen tugas
        Route::get('/tugas', [AssignmentController::class, 'index'])->name('assignments.index');
        Route::get('/tugas/baru', [AssignmentController::class, 'create'])->name('assignments.create');
        Route::post('/tugas', [AssignmentController::class, 'store'])->name('assignments.store');
        Route::get('/tugas/{assignment}', [AssignmentController::class, 'show'])->name('assignments.show');
        Route::get('/tugas/{assignment}/edit', [AssignmentController::class, 'edit'])->name('assignments.edit');
        Route::put('/tugas/{assignment}', [AssignmentController::class, 'update'])->name('assignments.update');
        Route::delete('/tugas/{assignment}', [AssignmentController::class, 'destroy'])->name('assignments.destroy');
        Route::get('/tugas/{assignment}/pengumpulan/{submission}', [AssignmentController::class, 'submission'])->name('assignments.submission');
        Route::post('/tugas/{assignment}/pengumpulan/{submission}', [AssignmentController::class, 'grade'])->name('assignments.grade');
    });
});
