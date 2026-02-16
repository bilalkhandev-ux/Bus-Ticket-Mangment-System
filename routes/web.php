<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BusController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ScheduleController;



Route::get('/', function () {
    return view('welcome');
});
//==============login================
Route::get('/login',[LoginController::class,'loginform'])->name('loginform');
Route::post('/userlogin',[LoginController::class,'login'])->name('user.login');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');





//=================customer secction=============
Route::get('/register',[CustomerController::class,'index'])->name('customerform');
Route::post('/store',[CustomerController::class,'store'])->name('store.customer');




//=================dashboard===============

Route::get('/customerdashboard',[CustomerController::class,'customerDashboard'])->name('customerDash');
Route::get('/admindashboard',[AdminController::class,'adminDashboard'])->name('adminDash');


//=====================buses====================

Route::middleware(['auth'])->group(function () {
    Route::get('/buses', [BusController::class, 'index'])->name('buses.index');
    Route::get('/buses/create', [BusController::class, 'create'])->name('buses.create');
    Route::post('/buses/store', [BusController::class, 'store'])->name('buses.store');
    Route::post('/buses/delete', [BusController::class, 'destroy'])->name('buses.delete');
    Route::post('/buses/edit', [BusController::class, 'edit'])->name('buses.edit');
    Route::post('/buses/update', [BusController::class, 'update'])->name('buses.update');

});

//================Routes==============

Route::middleware(['auth'])->group(function () {
   Route::get('/routes', [RouteController::class, 'index'])->name('routes.index');
    Route::get('/routes/create', [RouteController::class, 'create'])->name('routes.create');
    Route::post('/routes/store', [RouteController::class, 'store'])->name('routes.store');
    Route::post('/routes/delete', [RouteController::class, 'destroy'])->name('routes.delete');
    Route::post('/routes/edit', [RouteController::class, 'edit'])->name('routes.edit');
    Route::post('/routes/update', [RouteController::class, 'update'])->name('routes.update');
});

//=================schedules====================


Route::middleware(['auth'])->group(function () {
    Route::get('/schedules', [ScheduleController::class, 'index'])->name('schedules.index');
    Route::get('/schedules/create', [ScheduleController::class, 'create'])->name('schedules.create');
    Route::post('/schedules/store', [ScheduleController::class, 'store'])->name('schedules.store');
    Route::post('/schedules/delete', [ScheduleController::class, 'destroy'])->name('schedules.delete');
    Route::post('/schedules/edit', [ScheduleController::class, 'edit'])->name('schedules.edit');
    Route::post('/schedules/update', [ScheduleController::class, 'update'])->name('schedules.update');

});


//=============customer bookings================



Route::middleware(['auth'])->group(function () {
        Route::get('/customer/profile', [CustomerController::class, 'profile'])->name('customer.profile');
        Route::post('/customer/profile/update', [CustomerController::class, 'updateProfile'])->name('customer.profile.update');

    Route::get('/bookings/schedules', [BookingController::class, 'index'])->name('bookings.index');
    Route::post('/bookings/book', [BookingController::class, 'book'])->name('bookings.book');
    Route::post('/bookings/store', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/my', [BookingController::class, 'myBookings'])->name('my.bookings');
    Route::post('/bookings/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::get('/bookings/ticket/{id}', [BookingController::class, 'ticket'])->name('bookings.ticket');
});


//============admin-bookings===========

use App\Http\Controllers\AdminBookingController;

Route::middleware(['auth'])->group(function () {
    // Admin-only booking management
    Route::get('/admin/bookings', [AdminBookingController::class, 'index'])->name('admin.bookings');
    Route::post('/admin/bookings/confirm', [AdminBookingController::class, 'confirm'])->name('admin.bookings.confirm');
    Route::post('/admin/bookings/delete', [AdminBookingController::class, 'destroy'])->name('admin.bookings.delete');
 

});