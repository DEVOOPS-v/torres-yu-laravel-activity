<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecordLabel extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'name',
        'founded_year',
        'headquarters',
        'website',
    ];

    public function artists() {
        return $this->hasMany(Artist::class);

}
