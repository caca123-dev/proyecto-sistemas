<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Acta extends Model
{
    use HasFactory;

    protected $fillable = [
        'election_id',
        'mesa_id',
        'user_id',
        'blancos',
        'nulos',
        'observaciones'
    ];

    // Relaciones
    public function election()
    {
        return $this->belongsTo(Election::class);
    }

    public function mesa()
    {
        return $this->belongsTo(Mesa::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function actaResults()
    {
        return $this->hasMany(ActaResult::class);
    }
}
