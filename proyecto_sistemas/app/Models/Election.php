<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Election extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'fecha',
        'is_active'
    ];

    protected $casts = [
        'fecha' => 'date',
        'is_active' => 'boolean'
    ];

    // Relaciones
    public function candidates()
    {
        return $this->hasMany(Candidate::class);
    }

    public function actas()
    {
        return $this->hasMany(Acta::class);
    }
}
