<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ContactController;


// ___________________ADMIN___________________

Route::middleware(['preventbackhistory'])->group(function () {
    Route::get('/login',[AdminController::class, 'showLoginForm'])->name('login.form');
    Route::post('/login',[AdminController::class, 'login'])->name('login');

    Route::get('/dashboard',[AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/admin/bookings', [BookingController::class, 'index'])->name('admin.bookings');
    Route::post('/admin/bookings/confirm/{id}', [BookingController::class, 'approve'])->name('admin.bookings.confirm');
    Route::get('/admin/confirmed-booking', [BookingController::class, 'confirmedBookings'])->name('admin.booked-list');

    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');


});


// _________________CONTACT ENQUIRY_____________
Route::get('/contact-enquiry', [AdminController::class, 'contactEnquiry'])->name('contact.enquiry');
  

// ____________________PACKAGES__________________
Route::get('/admin/packages/index', [PackageController::class, 'index'])->name('admin.package.index');
Route::get('/admin/packages/create', [PackageController::class, 'create'])->name('admin.package.create');
Route::post('/admin/packages/store', [PackageController::class, 'store'])->name('admin.package.store');
Route::get('/admin/packages/{id}/edit', [PackageController::class, 'edit'])->name('admin.package.edit');
Route::put('/admin/packages/{id}/update', [PackageController::class, 'update'])->name('admin.package.update');
Route::delete('/admin/packages/{id}', [PackageController::class, 'destroy'])->name('admin.package.destroy');


// _____________________USER____________________
Route::view('/', 'user.index')->name('home');
Route::view('/about', 'user.about')->name('about');
Route::view('/gallery', 'user.gallery')->name('gallery');

Route::get('/packages', [PackageController::class, 'userPackages'])->name('packages');
Route::post('/packages/book', [BookingController::class, 'store'])->name('packages.book');

Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');



