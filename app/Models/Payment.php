<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    /** @use HasFactory<\Database\Factories\PaymentFactory> */
    use HasFactory;
    protected $fillable = [
        'parcel_id', 'transaction_id', 'method', 'amount', 'status'
    ];

    public function parcel()
    {
        return $this->belongsTo(Parcel::class);
    }
}
