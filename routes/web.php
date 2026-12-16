<?php

use App\Livewire\Admin\Analytics;
use App\Livewire\Admin\Rooms\RoomForm;
use App\Livewire\Admin\Rooms\RoomList;
use App\Livewire\Admin\Rooms\RoomShow;
use App\Livewire\Admin\RoomTypes\RoomTypeForm;
use App\Livewire\Admin\RoomTypes\RoomTypeList;
use App\Livewire\Admin\RoomTypes\RoomTypeShow;
use App\Livewire\Admin\Users\UserForm;
use App\Livewire\Admin\Users\UserList;
use App\Livewire\Admin\Users\UserShow;
use App\Livewire\Admin\Payments\PaymentList;
use App\Livewire\Admin\Payments\PaymentShow;
use App\Livewire\Admin\Bookings\BookingList;
use App\Livewire\Admin\Bookings\BookingShow;
use App\Livewire\Admin\Services\ServiceList;
use App\Livewire\Admin\Services\ServiceShow;
use App\Livewire\Admin\Services\ServiceForm;
use App\Livewire\BookingServices;
use App\Livewire\MealPlanChange;
use App\Livewire\MyBookings;
use App\Livewire\PaymentGateway;
use App\Livewire\RoomSearch;
use App\Livewire\SearchResults;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', RoomSearch::class)->name('search.index');
Route::get('/search/results', SearchResults::class)->name('search.results');

Route::view('dashboard', 'dashboard')->middleware(['auth', 'verified'])->name('dashboard');
Route::view('profile', 'profile')->middleware('auth')->name('profile');

Route::middleware('auth')->group(function () {
    Route::get('/my-bookings', MyBookings::class)->name('bookings.mine');
    Route::get('/my-bookings/{booking}/services', BookingServices::class)->name('services.index');
    Route::get('/booked-services/{bookedService}/meal-plan', MealPlanChange::class)->name('services.mealPlan.edit');

    // После входа вернуться к выбранной комнате и датам.
    Route::get('/bookings/prepare', function (Request $request) {
        return redirect()->route('search.results', [
            'check_in' => $request->query('check_in'),
            'check_out' => $request->query('check_out'),
            'guests' => $request->query('guests_count'),
            'booking' => $request->query('room_type_id'),
        ]);
    })->name('bookings.prepare');

    Route::get('/checkout', PaymentGateway::class)->name('checkout.show');
    Route::get('/checkout/services/{booking}', PaymentGateway::class)->name('checkout.service.show');
    Route::get('/checkout/meal-plans/{bookedService}', PaymentGateway::class)->name('checkout.mealPlan.show');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/analytics', Analytics::class)->name('analytics.index');

    Route::get('/admin/services', ServiceList::class)->name('adminServices.index');
    Route::get('/admin/services/create', ServiceForm::class)->name('adminServices.create');
    Route::get('/admin/services/{id}/edit', ServiceForm::class)->name('adminServices.edit');
    Route::get('/admin/services/{id}', ServiceShow::class)->name('adminServices.show');

    Route::get('/rooms', RoomList::class)->name('rooms.index');
    Route::get('/rooms/create', RoomForm::class)->name('rooms.create');
    Route::get('/rooms/{id}/edit', RoomForm::class)->name('rooms.edit');
    Route::get('/rooms/{id}', RoomShow::class)->name('rooms.show');

    Route::get('/roomTypes', RoomTypeList::class)->name('roomTypes.index');
    Route::get('/roomTypes/create', RoomTypeForm::class)->name('roomTypes.create');
    Route::get('/roomTypes/{id}/edit', RoomTypeForm::class)->name('roomTypes.edit');
    Route::get('/roomTypes/{id}', RoomTypeShow::class)->name('roomTypes.show');

    Route::get('/users', UserList::class)->name('users.index');
    Route::get('/users/create', UserForm::class)->name('users.create');
    Route::get('/users/{id}/edit', UserForm::class)->name('users.edit');
    Route::get('/users/{id}', UserShow::class)->name('users.show');

    Route::get('/payments', PaymentList::class)->name('payments.index');
    Route::get('/payments/{id}', PaymentShow::class)->name('payments.show');

    Route::get('/bookings', BookingList::class)->name('bookings.index');
    Route::get('/bookings/{id}', BookingShow::class)->name('bookings.show');
});

require __DIR__.'/auth.php';
