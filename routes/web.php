<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminReportController;

/*
|--------------------------------------------------------------------------
| WEB ROUTES UNTUK PENGGUNA UMUM (PUBLIK)
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'home'])->name('home');

// Halaman About
Route::get('/about', [PageController::class, 'about'])->name('about');

// Halaman Kamar (Publik)
Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
Route::get('/rooms/{id}', [RoomController::class, 'show'])->name('rooms.show');

// Proses Pemesanan (Publik)
Route::get('/booking/{room_id}', [BookingController::class, 'create'])->name('booking.create');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');

// Halaman Kontak (Publik)
Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Halaman Blog (Publik)
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{id}', [BlogController::class, 'show'])->name('blog.show');

// Halaman Galeri (Publik)
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');


/*
|--------------------------------------------------------------------------
| WEB ROUTES UNTUK ADMIN
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    
    // Route Login Admin (tidak perlu login)
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login']);

    // Route yang diproteksi (harus login admin dulu)
    Route::middleware('auth:admin')->group(function () {
        
        // Dashboard Admin
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        
        // --- Route Kelola Kamar (Admin) ---
        Route::get('/rooms', [AdminController::class, 'roomsIndex'])->name('rooms.index');
        Route::get('/rooms/create', [AdminController::class, 'roomsCreate'])->name('rooms.create');
        Route::post('/rooms', [AdminController::class, 'roomsStore'])->name('rooms.store');
        Route::get('/rooms/{room}/edit', [AdminController::class, 'roomsEdit'])->name('rooms.edit');
        Route::put('/rooms/{room}', [AdminController::class, 'roomsUpdate'])->name('rooms.update');
        Route::delete('/rooms/{room}', [AdminController::class, 'roomsDestroy'])->name('rooms.destroy');

        // --- Route Kelola Pemesanan (Admin) ---
        Route::get('/bookings', [AdminController::class, 'bookingsIndex'])->name('bookings.index');
        Route::get('/bookings/{booking}', [AdminController::class, 'bookingsShow'])->name('bookings.show');
        Route::put('/bookings/{booking}/confirm', [AdminController::class, 'bookingsConfirm'])->name('bookings.confirm');
        Route::put('/bookings/{booking}/cancel', [AdminController::class, 'bookingsCancel'])->name('bookings.cancel');

        // --- Route Kelola Kontak (Admin) ---
        Route::get('/contacts', [AdminController::class, 'contactsIndex'])->name('contacts.index');
        Route::delete('/contacts/{contact}', [AdminController::class, 'contactsDestroy'])->name('contacts.destroy');

        // --- Route Kelola Blog (Admin) ---
        Route::get('/posts', [AdminController::class, 'postsIndex'])->name('posts.index');
        Route::get('/posts/create', [AdminController::class, 'postsCreate'])->name('posts.create');
        Route::post('/posts', [AdminController::class, 'postsStore'])->name('posts.store');
        Route::get('/posts/{post}/edit', [AdminController::class, 'postsEdit'])->name('posts.edit');
        Route::put('/posts/{post}', [AdminController::class, 'postsUpdate'])->name('posts.update');
        Route::delete('/posts/{post}', [AdminController::class, 'postsDestroy'])->name('posts.destroy');

        // --- Route Laporan (Admin) ---
        Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/bookings-pdf', [AdminReportController::class, 'bookingsPdf'])->name('reports.bookings-pdf');
        Route::get('/reports/chart-data', [AdminReportController::class, 'getChartData'])->name('reports.chart-data');
        Route::get('/reports/bookings-pdf-filtered', [AdminReportController::class, 'bookingsPdfFiltered'])->name('reports.bookings-pdf-filtered'); 
        Route::get('/reports/rooms-excel', [AdminController::class, 'roomsExcel'])->name('reports.rooms-excel');
        
        // Logout Admin
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    });
});