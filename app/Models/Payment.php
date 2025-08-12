<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    //
    protected $table = 'payments';
    protected $fillable = [
        'tenant_id',
        'room_id',
        'reference',
        'transaction_id',
        'amount',
        'fees',
        'currency',
        'payment_method',
        'channel',
        'ip_address',
        'purpose',
        'description',
        'status',
        'gateway_response',
        'verified',
        'authorization_code',
        'card_type',
        'last4',
        'bank',
        'account_name',
        'paid_at'
    ];
    protected $casts = [
        'amount' => 'decimal:2',
        'fees' => 'decimal:2',
        'paid_at' => 'datetime',
        'verified' => 'boolean',
    ];
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}
