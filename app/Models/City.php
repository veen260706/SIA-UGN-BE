<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    protected $primaryKey = 'id_city';
    public $incrementing = false;
    protected $guarded = [];

    public function province()
    {
        return $this->belongsTo(Province::class, 'id_province', 'id_province');
    }
}
