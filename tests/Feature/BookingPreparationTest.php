<?php

use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Livewire\Volt\Volt;

beforeEach(function () {
    $this->roomType = RoomType::create([
        'name' => 'Комфорт — 2 места',
        'capacity' => 2,
        'price_per_night' => '80.00',
        'area' => 24,
    ]);

    $this->room = Room::create([
        'room_type_id' => $this->roomType->id,
        'number' => '201',
        'floor' => 2,
    ]);

    $this->bookingParameters = [
        'room_type_id' => $this->roomType->id,
        'check_in' => now()->addWeek()->toDateString(),
        'check_out' => now()->addWeek()->addDays(2)->toDateString(),
        'guests_count' => 2,
    ];

    $this->searchParameters = [
        'check_in' => $this->bookingParameters['check_in'],
        'check_out' => $this->bookingParameters['check_out'],
        'guests' => 2,
        'booking' => $this->roomType->id,
    ];

    $this->preparationUrl = route('bookings.prepare', $this->bookingParameters);
});

test('guests are sent to login and their booking selection is preserved', function () {
    $this->get($this->preparationUrl)
        ->assertRedirect(route('login'))
        ->assertSessionHas('url.intended');

    $intended = session('url.intended');
    parse_str(parse_url($intended, PHP_URL_QUERY), $parameters);

    expect(parse_url($intended, PHP_URL_PATH))->toBe('/bookings/prepare');
    expect($parameters)->toMatchArray($this->bookingParameters);

    $this->assertDatabaseCount('bookings', 0);
    $this->get(route('login'))->assertSee(route('register'));
});

test('guest result cards link to login preparation without showing a booking form', function () {
    $this->get(route('search.results', $this->searchParameters))
        ->assertOk()
        ->assertSee($this->preparationUrl)
        ->assertDontSee('data-booking-dialog', false);
});

test('authenticated users return to fresh results without creating a booking on get', function () {
    $this->actingAs(User::factory()->create())
        ->get($this->preparationUrl)
        ->assertRedirect(route('search.results', $this->searchParameters));

    $this->assertDatabaseCount('bookings', 0);
    $this->assertDatabaseCount('payments', 0);

    $this->get(route('search.results', $this->searchParameters))
        ->assertOk()
        ->assertSee('data-booking-open', false)
        ->assertSee('data-booking-dialog', false)
        ->assertSee('data-total-price="160,00"', false)
        ->assertDontSee('<details', false);
});

test('logging in returns the user to the selected booking', function () {
    $user = User::factory()->create();
    $this->get($this->preparationUrl);
    $intended = session('url.intended');

    Volt::test('pages.auth.login')
        ->set('form.email', $user->email)
        ->set('form.password', 'password')
        ->call('login')
        ->assertHasNoErrors()
        ->assertRedirect($intended);

    $this->assertAuthenticated();
});

test('registration returns the new user to the selected booking', function () {
    $this->get($this->preparationUrl);
    $this->get(route('register'))->assertOk();
    $intended = session('url.intended');

    Volt::test('pages.auth.register')
        ->set('name', 'Hotel Guest')
        ->set('email', 'guest@example.com')
        ->set('password', 'password')
        ->set('password_confirmation', 'password')
        ->call('register')
        ->assertHasNoErrors()
        ->assertRedirect($intended);

    $this->assertAuthenticated();
});

test('returning users are warned when their selected room type is no longer available', function () {
    $this->room->delete();

    $this->actingAs(User::factory()->create())
        ->get(route('search.results', $this->searchParameters))
        ->assertOk()
        ->assertSee('Выбранный номер уже недоступен на эти даты.')
        ->assertDontSee('data-booking-open', false);
});
