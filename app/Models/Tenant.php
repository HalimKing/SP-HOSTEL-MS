<?php

namespace App\Models;

use Illuminate\Container\Attributes\Auth;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class Tenant extends Authenticatable
{

    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;
    //
    protected $fillable = [
        'name',
        'nickname',
        'gender',
        'room_id',
        'phone',
        'alt_phone',
        'email',
        'password',
        'country',
        'region',
        'state',
        'city',
        'gps_address',
        'guardian_name',
        'guardian_relation',
        'guardian_gender',
        'guardian_phone',
        'guardian_alt_phone',
        'status',
        'notes',
    ];

      /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

      protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


    protected $table = 'tenants';

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function renewalrequest()
    {
        return $this->hasMany(RenewalRequest::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
