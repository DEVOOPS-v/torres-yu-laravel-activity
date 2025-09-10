<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Instrument extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'brand',
        'description',
    ];

    public function artistInstrument() {
        $this->belongsToMany(Artist::class, 'artist_instrument')
             ->withPivot('proficiency_level', 'is_primary')
             ->withTimestamps();
    }
}
