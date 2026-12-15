<?php

namespace App\Livewire;

use App\Services\SearchService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.app')]
class SearchResults extends Component
{
    #[Locked]
    public array $search;

    public function mount(Request $request)
    {
        $validator = Validator::make($request->query(), [
            'check_in' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'check_out' => ['required', 'date_format:Y-m-d', 'after:check_in'],
            'guests' => ['required', 'integer', 'min:1'],
            'booking' => ['nullable', 'integer', 'min:1'],
            'services' => ['sometimes', 'array', 'max:6'],
            'services.*.id' => ['required', 'integer', 'distinct', 'exists:services,id'],
            'services.*.quantity' => ['sometimes', 'integer', 'min:1', 'max:4294967295'],
        ]);

        if ($validator->fails()) {
            return redirect()->route('search.index')->with('error', $validator->errors()->first());
        }

        $this->search = $validator->validated();
    }

    public function render(SearchService $searchService)
    {
        $checkIn = Carbon::parse($this->search['check_in']);
        $checkOut = Carbon::parse($this->search['check_out']);
        $guests = (int) $this->search['guests'];
        $roomTypes = $searchService->findRooms($checkIn, $checkOut, $guests, auth()->id());

        return view('livewire.search-results', [
            'roomTypes' => $roomTypes,
            'checkIn' => $checkIn,
            'checkOut' => $checkOut,
            'guests' => $guests,
            'nights' => (int) $checkIn->diffInDays($checkOut),
            'selectedRoomTypeId' => $this->search['booking'] ?? null,
        ]);
    }
}
