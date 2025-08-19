<?php

namespace App\Http\Controllers;

use App\Models\Acta;
use App\Models\Election;
use App\Models\Mesa;
use App\Models\User;
use App\Models\Candidate;
use Illuminate\Http\Request;

class ActaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $actas = Acta::with(['election', 'mesa', 'user'])->orderBy('created_at', 'desc')->get();
        return view('actas.index', compact('actas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $elections = Election::where('is_active', true)->get();
        $mesas = Mesa::all();
        $users = User::where('is_active', true)->get();
        $candidates = Candidate::with('election')->get();
        
        return view('actas.create', compact('elections', 'mesas', 'users', 'candidates'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'election_id' => 'required|exists:elections,id',
            'mesa_id' => 'required|exists:mesas,id',
            'user_id' => 'required|exists:users,id',
            'blancos' => 'required|integer|min:0',
            'nulos' => 'required|integer|min:0',
            'observaciones' => 'nullable|string',
            'candidate_votes' => 'required|array'
        ]);

        $acta = Acta::create($request->except('candidate_votes'));

        // Guardar votos por candidato
        foreach ($request->candidate_votes as $candidateId => $votos) {
            if ($votos > 0) {
                $acta->actaResults()->create([
                    'candidate_id' => $candidateId,
                    'votos' => $votos
                ]);
            }
        }

        return redirect()->route('actas.index')
            ->with('success', 'Acta creada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Acta $acta)
    {
        $acta->load(['election', 'mesa', 'user', 'actaResults.candidate']);
        return view('actas.show', compact('acta'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Acta $acta)
    {
        $elections = Election::where('is_active', true)->get();
        $mesas = Mesa::all();
        $users = User::where('is_active', true)->get();
        $candidates = Candidate::with('election')->get();
        
        return view('actas.edit', compact('acta', 'elections', 'mesas', 'users', 'candidates'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Acta $acta)
    {
        $request->validate([
            'election_id' => 'required|exists:elections,id',
            'mesa_id' => 'required|exists:mesas,id',
            'user_id' => 'required|exists:users,id',
            'blancos' => 'required|integer|min:0',
            'nulos' => 'required|integer|min:0',
            'observaciones' => 'nullable|string',
            'candidate_votes' => 'required|array'
        ]);

        $acta->update($request->except('candidate_votes'));

        // Actualizar votos por candidato
        $acta->actaResults()->delete();
        foreach ($request->candidate_votes as $candidateId => $votos) {
            if ($votos > 0) {
                $acta->actaResults()->create([
                    'candidate_id' => $candidateId,
                    'votos' => $votos
                ]);
            }
        }

        return redirect()->route('actas.index')
            ->with('success', 'Acta actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Acta $acta)
    {
        $acta->delete();

        return redirect()->route('actas.index')
            ->with('success', 'Acta eliminada exitosamente.');
    }
}
