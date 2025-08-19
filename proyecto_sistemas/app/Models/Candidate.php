<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
    use HasFactory;

    protected $fillable = [
        'election_id',
        'nombre',
        'sigla',
        'color_hex'
    ];

    // Relaciones
    public function election()
    {
        return $this->belongsTo(Election::class);
    }

    public function actaResults()
    {
        return $this->hasMany(ActaResult::class);
    }
}
