<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParcelStatus extends Model
{
    /** @use HasFactory<\Database\Factories\ParcelStatusFactory> */
    use HasFactory;

    protected $fillable = [
        'parcel_id', 'status', 'location', 'latitude', 'longitude'
    ];

    public function parcel()
    {
        return $this->belongsTo(Parcel::class);
    }
}
