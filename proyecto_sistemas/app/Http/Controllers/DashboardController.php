<?php

namespace App\Http\Controllers;

use App\Models\Election;
use App\Models\Candidate;
use App\Models\Acta;
use App\Models\ActaResult;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Obtener la elección activa
        $election = Election::where('is_active', true)->first();
        
        if (!$election) {
            return view('dashboard.index', [
                'election' => null,
                'candidates' => collect(),
                'totalVotes' => 0,
                'lastUpdate' => now()
            ]);
        }

        // Obtener candidatos con sus votos totales
        $candidates = Candidate::where('election_id', $election->id)
            ->with(['actaResults' => function($query) {
                $query->select('candidate_id', 'votos');
            }])
            ->get()
            ->map(function($candidate) {
                $totalVotes = $candidate->actaResults->sum('votos');
                return [
                    'id' => $candidate->id,
                    'nombre' => $candidate->nombre,
                    'sigla' => $candidate->sigla,
                    'color_hex' => $candidate->color_hex,
                    'votos' => $totalVotes
                ];
            });

        // Calcular total de votos
        $totalVotes = $candidates->sum('votos');

        // Obtener última actualización
        $lastUpdate = Acta::where('election_id', $election->id)
            ->latest('updated_at')
            ->value('updated_at') ?? now();

        return view('dashboard.index', [
            'election' => $election,
            'candidates' => $candidates,
            'totalVotes' => $totalVotes,
            'lastUpdate' => $lastUpdate
        ]);
    }
}
