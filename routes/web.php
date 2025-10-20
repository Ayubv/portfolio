<?php

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController; // 👈 Add this if missing

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

// ✅ Public blog routes
Route::get('/blogs/{slug}', [HomeController::class, 'show'])->name('frontend.blogs.show');
Route::get('/category/{id}', [BlogController::class, 'category'])->name('blogs.category');

// ✅ Contact form (publicly accessible)
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/contacts', [ContactController::class, 'index'])->name('contact.index');

/*
|--------------------------------------------------------------------------
| Resume PDF Routes
|--------------------------------------------------------------------------
*/

Route::get('/resume/pdf', function () {
    $pdf = Pdf::loadView('resume_pdf');
    return $pdf->stream('Ayub_Ali_Resume.pdf');
});

Route::get('/resume/pdf/download', function () {
    $pdf = Pdf::loadView('resume_pdf');
    return $pdf->download('Ayub_Ali_Resume.pdf');
});

/*
|--------------------------------------------------------------------------
| Dashboard (Authenticated)
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Admin Routes (Only Admin Role)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('blogs', BlogController::class);
    Route::resource('categories', CategoryController::class);

     Route::get('/admin/contacts', [ContactController::class, 'allContacts'])->name('admin.contacts');



});

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';
