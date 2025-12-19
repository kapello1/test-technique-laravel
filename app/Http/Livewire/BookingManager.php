<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BookingManager extends Component
{
    public $property_id;
    public $date;
    public $bookings = [];

    protected $rules = [
        'property_id' => 'required|integer',
        'date' => 'required|date',
    ];

    protected $listeners = [
        'refreshBookings' => 'loadBookings',
    ];

    public function mount()
    {
        $this->loadBookings();
    }

    public function loadBookings()
    {
        $this->bookings = DB::table('bookings')
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get();
    }

    public function createBooking()
    {
        $this->validate();

        $id = DB::table('bookings')->insertGetId([
            'user_id' => Auth::id(),
            'property_id' => $this->property_id,
            'date' => $this->date,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        $this->reset(['property_id', 'date']);
        $this->loadBookings();

        $this->dispatchBrowserEvent('notify', ['message' => 'Réservation créée.']);
        $this->emit('bookingCreated', $id);
    }

    public function cancelBooking($id)
    {
        DB::table('bookings')->where('id', $id)->delete();

        $this->loadBookings();
        $this->dispatchBrowserEvent('notify', ['message' => 'Réservation annulée.']);
        $this->emit('bookingCancelled', $id);
    }

    public function render()
    {
        return view('livewire.booking-manager');
    }
}
