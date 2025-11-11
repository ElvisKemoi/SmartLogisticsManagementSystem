<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parcel extends Model
{
    /** @use HasFactory<\Database\Factories\ParcelFactory> */
    use HasFactory;

    protected $fillable = [
        'sender_id',
        'receiver_id',
        'tracking_number',
        'description',
        'pickup_location',
        'delivery_location',
        'pickup_latitude',
        'pickup_longitude',
        'delivery_latitude',
        'delivery_longitude',
        'status'
    ];

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function delivery()
    {
        return $this->hasOne(Delivery::class);
    }

    public function statuses()
    {
        return $this->hasMany(ParcelStatus::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function feedback()
    {
        return $this->hasMany(Feedback::class);
    }
}
