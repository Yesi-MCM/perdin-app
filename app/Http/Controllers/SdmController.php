<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\City;
use App\Models\PerdinRequest;
use Illuminate\Support\Facades\Auth;

class SdmController extends Controller
{
    /**
     * Display SDM Dashboard (Requests list)
     */
    public function index()
    {
        $pending = PerdinRequest::where('status', 'PENDING')
            ->with(['user', 'originCity', 'destinationCity'])
            ->latest()
            ->get();

        $history = PerdinRequest::whereIn('status', ['APPROVED', 'REJECTED'])
            ->with(['user', 'originCity', 'destinationCity', 'processor'])
            ->latest()
            ->get();

        return view('sdm.dashboard', compact('pending', 'history'));
    }

    /**
     * Approve a Perdin Request
     */
    public function approve($id)
    {
        $perdin = PerdinRequest::findOrFail($id);
        
        $perdin->update([
            'status' => 'APPROVED',
            'processed_by' => Auth::id(),
            'processed_at' => now(),
        ]);

        return back()->with('success', 'Permohonan perjalanan dinas berhasil disetujui.');
    }

    /**
     * Reject a Perdin Request
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'nullable|string',
        ]);

        $perdin = PerdinRequest::findOrFail($id);

        $perdin->update([
            'status' => 'REJECTED',
            'processed_by' => Auth::id(),
            'processed_at' => now(),
            'rejection_reason' => $request->rejection_reason ?? 'Ditolak oleh SDM',
        ]);

        return back()->with('success', 'Permohonan perjalanan dinas telah ditolak.');
    }

    /**
     * Manage Cities CRUD
     */
    public function cities()
    {
        $cities = City::all();
        return view('sdm.cities', compact('cities'));
    }

    /**
     * Add or Update a City
     */
    public function storeCity(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'province' => 'required|string|max:255',
            'island' => 'required|string|max:255',
            'is_foreign' => 'required|boolean',
        ]);

        City::updateOrCreate(
            ['id' => $request->id],
            [
                'name' => $request->name,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'province' => $request->province,
                'island' => $request->island,
                'is_foreign' => $request->is_foreign,
            ]
        );

        $msg = $request->id ? 'Data kota berhasil diperbarui.' : 'Data kota berhasil ditambahkan.';
        return back()->with('success', $msg);
    }

    /**
     * Delete a City
     */
    public function destroyCity($id)
    {
        $city = City::findOrFail($id);
        $city->delete();

        return back()->with('success', 'Data kota berhasil dihapus.');
    }
}
