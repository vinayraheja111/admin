<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    protected $fillable = [
        'state_name',
        'is_active',
    ];

    public function cities()
    {
        return $this->hasMany(City::class);
    }
}
