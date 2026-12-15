<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PaymentGatewayController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\RoomTypeController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\UserController;

Route::get('/', [SearchController::class, 'index'])->name('search.index');
Route::get('/search/results', [SearchController::class, 'results'])->name('search.results');

Route::view('dashboard', 'dashboard')
->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
->middleware(['auth'])
    ->name('profile');

Route::middleware(['auth'])->group(function () {

    // Customer account
    Route::get('/my-bookings', [BookingController::class, 'indexForUser'])->name('bookings.mine');
    Route::put('/cancel-booking', [BookingController::class, 'cancelBooking'])->name('bookings.cancel');


    // Services for a customer's booking
    Route::get('/my-bookings/{booking}/services', [ServiceController::class, 'index'])->name('services.index');
    Route::post('/my-bookings/{booking}/services', [ServiceController::class, 'store'])->name('services.store');
    Route::put('/booked-services/{bookedService}/cancel', [ServiceController::class, 'cancelBookedService'])->name('services.cancel');
    Route::get('/booked-services/{bookedService}/meal-plan', [ServiceController::class, 'editMealPlan'])->name('services.mealPlan.edit');
    Route::put('/booked-services/{bookedService}/meal-plan', [ServiceController::class, 'changeMealPlan'])->name('services.mealPlan.update');

    // Bookings
    Route::get('/bookings/prepare', [BookingController::class, 'prepare'])->name('bookings.prepare');

    // Payment gateway
    Route::post('/checkout', [PaymentGatewayController::class, 'reserve'])->name('checkout.reserve');
    Route::get('/checkout', [PaymentGatewayController::class, 'show'])->name('checkout.show');
    Route::post('/checkout/pay', [PaymentGatewayController::class, 'pay'])->name('checkout.pay');
    Route::get('/checkout/services/{booking}', [PaymentGatewayController::class, 'showService'])->name('checkout.service.show');
    Route::post('/checkout/services/{booking}/pay', [PaymentGatewayController::class, 'payService'])->name('checkout.service.pay');
    Route::get('/checkout/meal-plans/{bookedService}', [PaymentGatewayController::class, 'showMealPlan'])->name('checkout.mealPlan.show');
    Route::post('/checkout/meal-plans/{bookedService}/pay', [PaymentGatewayController::class, 'payMealPlan'])->name('checkout.mealPlan.pay');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    // Payments
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/{id}', [PaymentController::class, 'show'])->name('payments.show');
    Route::delete('/payments/{id}', [PaymentController::class, 'destroy'])->name('payments.destroy');

    // Bookings
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{id}', [BookingController::class, 'show'])->name('bookings.show');
    Route::delete('/bookings/{id}', [BookingController::class, 'destroy'])->name('bookings.destroy');

    // Booked Services
    Route::delete('/booked-services/{id}', [ServiceController::class, 'destroy'])->name('services.destroy');

    // Rooms
    Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
    Route::get('/rooms/create', [RoomController::class, 'create'])->name('rooms.create');
    Route::post('/rooms', [RoomController::class, 'store'])->name('rooms.store');
    Route::get('/rooms/{id}', [RoomController::class, 'show'])->name('rooms.show');
    Route::get('/rooms/{id}/edit', [RoomController::class, 'edit'])->name('rooms.edit');
    Route::put('/rooms/{id}', [RoomController::class, 'update'])->name('rooms.update');
    Route::delete('/rooms/{id}', [RoomController::class, 'destroy'])->name('rooms.destroy');

    // Room Types
    Route::get('/roomTypes', [RoomTypeController::class, 'index'])->name('roomTypes.index');
    Route::get('/roomTypes/create', [RoomTypeController::class, 'create'])->name('roomTypes.create');
    Route::post('/roomTypes', [RoomTypeController::class, 'store'])->name('roomTypes.store');
    Route::get('/roomTypes/{id}', [RoomTypeController::class, 'show'])->name('roomTypes.show');
    Route::get('/roomTypes/{id}/edit', [RoomTypeController::class, 'edit'])->name('roomTypes.edit');
    Route::put('/roomTypes/{id}', [RoomTypeController::class, 'update'])->name('roomTypes.update');
    Route::delete('/roomTypes/{id}', [RoomTypeController::class, 'destroy'])->name('roomTypes.destroy');

    // Users
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
});

require __DIR__.'/auth.php';
