<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\Player;
use App\Models\Court;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class RentalController extends Controller
{
  
    public function index()
    {
        $rentals = Rental::with(['player', 'court'])->latest()->get();
        return view('rentals.index', compact('rentals'));
    }

   
    public function create()
    {
        $players = Player::all();
        $courts = Court::where('is_available', true)->get();
        return view('rentals.create', compact('players', 'courts'));
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'court_id' => 'required|exists:courts,id',
            'rental_start' => 'required|date',
            'rental_end' => 'required|date|after:rental_start',
        ]);

        $court = Court::findOrFail($request->court_id);
        $hours = \Carbon\Carbon::parse($request->rental_start)
            ->diffInHours($request->rental_end);
        $totalCost = $hours * $court->rate_per_hour;

        Rental::create([
            'player_id' => Auth::id(),   //only display the logged in user name in the rental list
            'court_id' => $request->court_id,
            'rental_start' => $request->rental_start,
            'rental_end' => $request->rental_end,
            'total_cost' => $totalCost,
            'status' => 'active',
        ]);

        $court->update(['is_available' => false]);

        return redirect()->route('rentals.index')->with('success', 'Rental created!');
    }

   
    public function cancel($id)
    {
        $rental = Rental::findOrFail($id);
        $rental->update(['status' => 'cancelled']);

        
        $rental->court->update(['is_available' => true]);

        return redirect()->route('rentals.index')->with('success', 'Rental cancelled.');
    }
}