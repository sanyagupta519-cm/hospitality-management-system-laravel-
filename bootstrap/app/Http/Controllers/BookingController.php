<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Room;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index() {
        $bookings = Booking::all();
        return view('bookings.index', compact('bookings'));
    }

    public function create() {
        $customers = Customer::all();
        $rooms = Room::all();
        return view('bookings.create', compact('customers','rooms'));
    }

    public function store(Request $request) {
        Booking::create($request->all());
        return redirect('/bookings');
    }
}
