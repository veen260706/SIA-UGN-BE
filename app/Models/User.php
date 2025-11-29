<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * ✅ FIX: Specify primary key
     */
    protected $primaryKey = 'id_user';

    /**
     * ✅ FIX: Karena primary key bukan 'id', set ini ke false
     */
    public $incrementing = true;

    /**
     * ✅ FIX: Tipe data primary key
     */
    protected $keyType = 'int';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'username',
        'is_active'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean'
    ];

    /**
     * ✅ FIX: Override method untuk dapat primary key value
     */
    public function getKey()
    {
        return $this->id_user;
    }

    /**
     * ✅ FIX: Override untuk relationship
     */
    public function getForeignKey()
    {
        return 'id_user';
    }
}