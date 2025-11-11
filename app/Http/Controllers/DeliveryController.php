<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssignDeliveryRequest;
use App\Models\Delivery;
use App\Http\Requests\StoreDeliveryRequest;
use App\Http\Requests\UpdateDeliveryRequest;
use App\Models\Parcel;
use App\Traits\HasRole;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DeliveryController extends Controller
{
    use HasRole;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDeliveryRequest $request)
    {
        //
    }

    /**
     * Assign parcel to agent.
     */
    public function assign(AssignDeliveryRequest $request)
    {
        $this->authorizeRole('admin');

        $validated = $request->validated();

        $parcel = Parcel::findOrFail($validated['parcel_id']);

        if ($parcel->status !== 'pending') {
            return response()->json(['message' => 'Parcel already assigned or delivered'], 400);
        }

        $delivery = Delivery::create([
            'parcel_id' => $parcel->id,
            'agent_id' => $validated['agent_id'],
            'assigned_at' => Carbon::now(),
            'status' => 'assigned'
        ]);

        $parcel->update(['status' => 'assigned']);

        return response()->json([
            'message' => 'Parcel assigned successfully',
            'delivery' => $delivery
        ]);
    }

    // 🚴 Agent: Update delivery status
    public function updateStatus(Request $request, Delivery $delivery)
    {
        $this->authorizeRole('agent');

        $validated = $request->validate([
            'status' => 'required|in:picked_up,in_transit,delivered',
        ]);

        $user = $request->user();

        if ($delivery->agent_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $delivery->update([
            'status' => $validated['status'],
            'picked_at' => $validated['status'] === 'picked_up' ? now() : $delivery->picked_at,
            'delivered_at' => $validated['status'] === 'delivered' ? now() : $delivery->delivered_at,
        ]);

        // Also update parcel status
        $delivery->parcel->update(['status' => $validated['status']]);

        return response()->json(['message' => 'Delivery status updated']);
    }

    // 📦 Agent: My deliveries
    public function myDeliveries(Request $request)
    {
        $this->authorizeRole('agent');

        $user = $request->user();

        $deliveries = Delivery::where('agent_id', $user->id)
            ->with('parcel')
            ->latest()
            ->get();

        return response()->json($deliveries);
    }
    /**
     * Display the specified resource.
     */
    public function show(Delivery $delivery)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDeliveryRequest $request, Delivery $delivery)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Delivery $delivery)
    {
        //
    }
}
