<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    //
    protected $fillable = ['name', 'price'];
    protected $table = 'rooms';
    protected $primaryKey = 'id';
    public $timestamps = true;
    // You can define any additional properties or methods here as needed.
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function tenant()
    {
        return $this->hasMany(Tenant::class);
    }

    public function renewalrequest()
    {
        return $this->hasMany(RenewalRequest::class);
    }
}
