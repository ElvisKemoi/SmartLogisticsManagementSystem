<?php

namespace App\Http\Controllers;

use App\Models\Parcel;
use App\Models\Payment;
use App\Http\Requests\StorePaymentRequest;
use App\Http\Requests\UpdatePaymentRequest;
use App\Traits\HasRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    use HasRole;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role->name === 'admin') {
            $payments = Payment::with('parcel')->latest()->get();
        } else {
            $payments = Payment::whereHas('parcel', function ($q) use ($user) {
                $q->where('sender_id', $user->id);
            })->with('parcel')->get();
        }

        return response()->json($payments);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePaymentRequest $request)
    {
        $this->authorizeRole('customer');
        
        $validated = $request->validated();

        $parcel = Parcel::findOrFail($validated['parcel_id']);

        if ($parcel->payment) {
            return response()->json(['message' => 'Payment already exists'], 400);
        }

        $payment = Payment::create([
            'parcel_id' => $parcel->id,
            'transaction_id' => strtoupper(Str::random(12)),
            'method' => $validated['method'],
            'amount' => $validated['amount'],
            'status' => 'completed'
        ]);

        return response()->json([
            'message' => 'Payment recorded successfully',
            'payment' => $payment
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Payment $payment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePaymentRequest $request, Payment $payment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Payment $payment)
    {
        //
    }
}
