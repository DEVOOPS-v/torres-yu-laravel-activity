<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Artist extends Model
{
    use HasFactory;

    protected $fillable = [
        'record_label_id', 
        'full_name',
        'stage_name',
        'genre',
        'status',
    ];

    public function recordLabel() {
        return $this->belongsTo(RecordLabel::class);
    }

     public function songs() {
        return $this->hasMany(Song::class);
     }

    public function artistInstrument() {
        return $this->belongsToMany(Instrument::class, 'artist_instrument')
                    ->withPivot('proficiency_level', 'is_primary')
                    ->withTimestamps();
    }
}
