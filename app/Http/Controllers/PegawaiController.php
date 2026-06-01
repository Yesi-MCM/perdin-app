<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\City;
use App\Models\PerdinRequest;
use App\Services\PerdinCalculator;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PegawaiController extends Controller
{
    /**
     * Display Pegawai Dashboard
     */
    public function index()
    {
        $user = Auth::user();
        $requests = PerdinRequest::where('user_id', $user->id)
            ->with(['originCity', 'destinationCity'])
            ->latest()
            ->get();
            
        $cities = City::all();

        return view('pegawai.dashboard', compact('requests', 'cities'));
    }

    /**
     * Submit a new Perdin request
     */
    public function store(Request $request)
    {
        $request->validate([
            'origin_city_id' => 'required|exists:cities,id',
            'destination_city_id' => 'required|exists:cities,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'purpose' => 'required|string',
        ]);

        $origin = City::find($request->origin_city_id);
        $destination = City::find($request->destination_city_id);

        $start = Carbon::parse($request->start_date);
        $end = Carbon::parse($request->end_date);
        $durationDays = $start->diffInDays($end) + 1;

        $distance = PerdinCalculator::calculateDistance(
            $origin->latitude,
            $origin->longitude,
            $destination->latitude,
            $destination->longitude
        );

        $allowanceInfo = PerdinCalculator::determineAllowance($origin, $destination);

        $dailyAllowance = $allowanceInfo['rate'];
        $totalAllowance = $durationDays * $dailyAllowance;

        PerdinRequest::create([
            'user_id' => Auth::id(),
            'origin_city_id' => $origin->id,
            'destination_city_id' => $destination->id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'duration_days' => $durationDays,
            'purpose' => $request->purpose,
            'distance_km' => $distance,
            'daily_allowance' => $dailyAllowance,
            'total_allowance' => $totalAllowance,
            'status' => 'PENDING',
        ]);

        return back()->with('success', 'Permohonan perjalanan dinas berhasil diajukan.');
    }

    /**
     * Estimate perdin calculations via API
     */
    public function estimate(Request $request)
    {
        $request->validate([
            'origin_id' => 'required|exists:cities,id',
            'destination_id' => 'required|exists:cities,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $origin = City::find($request->origin_id);
        $destination = City::find($request->destination_id);

        $start = Carbon::parse($request->start_date);
        $end = Carbon::parse($request->end_date);
        $durationDays = $start->diffInDays($end) + 1;

        $distance = PerdinCalculator::calculateDistance(
            $origin->latitude,
            $origin->longitude,
            $destination->latitude,
            $destination->longitude
        );

        $allowanceInfo = PerdinCalculator::determineAllowance($origin, $destination);

        return response()->json([
            'distance' => round($distance, 1),
            'duration' => $durationDays,
            'rate' => $allowanceInfo['rate'],
            'currency' => $allowanceInfo['currency'],
            'total' => $durationDays * $allowanceInfo['rate'],
            'description' => $allowanceInfo['description']
        ]);
    }
}
