<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    protected $primaryKey = 'id_province';
    public $incrementing = false; // Karena ID diatur secara manual
    protected $guarded = [];

    public function cities()
    {
        return $this->hasMany(City::class, 'id_province', 'id_province');
    }
}