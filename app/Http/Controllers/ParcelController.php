<?php

namespace App\Http\Controllers;

use App\Models\Parcel;
use App\Http\Requests\StoreParcelRequest;
use App\Http\Requests\UpdateParcelRequest;
use App\Traits\HasRole;
use Illuminate\Support\Str;
use Log;
use Illuminate\Http\Request;

class ParcelController extends Controller
{
    use HasRole;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role->name === 'admin') {
            $parcels = Parcel::with(['sender', 'receiver', 'delivery'])->latest()->get();
        } elseif ($user->role->name === 'agent') {
            $parcels = Parcel::whereHas('delivery', function ($q) use ($user) {
                $q->where('agent_id', $user->id);
            })->with(['sender', 'receiver'])->get();
        } else {
            $parcels = Parcel::where('sender_id', $user->id)
                ->orWhere('receiver_id', $user->id)
                ->with(['delivery'])
                ->get();
        }

        return response()->json($parcels);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreParcelRequest $request)
    {
        $this->authorizeRole('customer');

        $validated = $request->validated();

        $parcel = Parcel::create([
            'sender_id' => $request->user()->id,
            'receiver_id' => $validated['receiver_id'] ?? null,
            'tracking_number' => strtoupper(Str::random(10)),
            'description' => $validated['description'],
            'pickup_location' => $validated['pickup_location'],
            'delivery_location' => $validated['delivery_location'],
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Parcel created successfully',
            'parcel' => $parcel
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Parcel $parcel)
    {
        $parcel->load(['sender', 'receiver', 'delivery', 'statuses']);
        return response()->json($parcel);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateParcelRequest $request, Parcel $parcel)
    {
        //
    }
    /**
     * Cancel the specified resource in storage.
     */
    public function cancel(Request $request, Parcel $parcel)
    {
        $this->authorizeRole('customer');

        if ($parcel->sender_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($parcel->status === 'delivered') {
            return response()->json(['message' => 'Cannot cancel delivered parcel'], 400);
        }

        $parcel->update(['status' => 'cancelled']);

        return response()->json(['message' => 'Parcel cancelled successfully']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Parcel $parcel)
    {
        //
    }
}
