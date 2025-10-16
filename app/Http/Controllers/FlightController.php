<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Flight;

class FlightController extends Controller
{
    // tampilkan semua penerbangan + filter
    public function index(Request $request)
    {
        $origins = Flight::select('origin')->distinct()->pluck('origin');
        $destinations = Flight::select('destination')->distinct()->pluck('destination');

        $query = Flight::query();

        if ($request->filled('origin')) {
            $query->where('origin', $request->origin);
        }

        if ($request->filled('destination')) {
            $query->where('destination', $request->destination);
        }

        $flights = $query->orderBy('departure_time', 'asc')->get();

        return view('flights.index', compact('flights', 'origins', 'destinations'));
    }
}
