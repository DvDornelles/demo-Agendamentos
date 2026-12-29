<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cut extends Model
{
    protected $fillable = [
        'name',
        'duration_minutes',
        'image_path',
        'active',
    ];

    public function appointments(): HasMany{
        return $this->hasMany(Appointment::class);
    }
}
