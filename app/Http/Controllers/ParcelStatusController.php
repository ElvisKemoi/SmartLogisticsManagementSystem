<?php

namespace App\Http\Controllers;

use App\Models\ParcelStatus;
use App\Http\Requests\StoreParcelStatusRequest;
use App\Http\Requests\UpdateParcelStatusRequest;

class ParcelStatusController extends Controller
{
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
    public function store(StoreParcelStatusRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(ParcelStatus $parcelStatus)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateParcelStatusRequest $request, ParcelStatus $parcelStatus)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ParcelStatus $parcelStatus)
    {
        //
    }
}
