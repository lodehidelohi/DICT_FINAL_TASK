<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Court extends Model
{
    protected $fillable = ['name', 'type', 'rate_per_hour', 'is_available'];

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }
}
