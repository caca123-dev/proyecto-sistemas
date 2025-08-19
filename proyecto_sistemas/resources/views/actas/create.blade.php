@extends('layouts.app')

@section('title', 'Relleno de votaciones')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Relleno de votaciones</h1>
    <p class="text-muted mb-4">Boleta: 0/{{ $candidates->count() }}</p>

    <form action="{{ route('actas.store') }}" method="POST" id="voteForm">
        @csrf
        
        <div class="row">
            @foreach($candidates as $index => $candidate)
                <div class="col-md-3 mb-4">
                    <div class="candidate-card {{ $index % 4 === 0 || $index % 4 === 4 || $index % 4 === 8 ? 'dark' : ($index % 4 === 1 || $index % 4 === 5 || $index % 4 === 9 ? 'medium' : '') }}">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-user me-2"></i>
                            <h6 class="mb-0">{{ $candidate->nombre }}</h6>
                        </div>
                        <div class="text-center">
                                <div class="vote-checkbox-container">
                                <input type="checkbox" 
                                       class="vote-checkbox" 
                                       name="candidate_votes[{{ $candidate->id }}]" 
                                       value="1" 
                                       id="candidate_{{ $candidate->id }}">
                                <label for="candidate_{{ $candidate->id }}" class="vote-checkbox-label">
                                    <span class="checkbox-mark">X</span>
                                </label>
                            </div>
                            <label class="form-label mt-2">Votos</label>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Additional form fields -->
        <input type="hidden" name="election_id" value="{{ request('election_id', $elections->first()->id ?? '') }}">
        <input type="hidden" name="mesa_id" value="1">
        <input type="hidden" name="user_id" value="1">
        <input type="hidden" name="blancos" value="0">
        <input type="hidden" name="nulos" value="0">
        <input type="hidden" name="observaciones" value="">

        <button type="submit" class="save-btn">
            <i class="fas fa-save me-2"></i>Guardar
        </button>
    </form>
</div>

<style>
.vote-checkbox-container {
    position: relative;
    display: inline-block;
    margin-bottom: 10px;
}

.vote-checkbox {
    display: none;
}

.vote-checkbox-label {
    display: inline-block;
    width: 80px;
    height: 80px;
    background: white;
    border: 2px solid #ddd;
    border-radius: 12px;
    cursor: pointer;
    position: relative;
    transition: all 0.3s ease;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.vote-checkbox-label:hover {
    border-color: #3498db;
    background-color: #f8f9fa;
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    transform: translateY(-2px);
}

.vote-checkbox:checked + .vote-checkbox-label {
    background-color: #3498db;
    border-color: #3498db;
    color: white;
    box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
    transform: translateY(-2px);
}

.checkbox-mark {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-size: 32px;
    font-weight: bold;
    opacity: 0;
    transition: opacity 0.3s ease;
    color: white;
}

.vote-checkbox:checked + .vote-checkbox-label .checkbox-mark {
    opacity: 1;
}

/* Estilos específicos para diferentes colores de tarjetas */
.candidate-card.dark .vote-checkbox-label {
    border-color: #34495e;
    box-shadow: 0 2px 4px rgba(44, 62, 80, 0.2);
}

.candidate-card.dark .vote-checkbox-label:hover {
    border-color: #3498db;
    box-shadow: 0 4px 8px rgba(44, 62, 80, 0.3);
}

.candidate-card.medium .vote-checkbox-label {
    border-color: #7f8c8d;
    box-shadow: 0 2px 4px rgba(149, 165, 166, 0.2);
}

.candidate-card.medium .vote-checkbox-label:hover {
    border-color: #3498db;
    box-shadow: 0 4px 8px rgba(149, 165, 166, 0.3);
}

.candidate-card .vote-checkbox-label {
    border-color: #e0e0e0;
}

.candidate-card .vote-checkbox-label:hover {
    border-color: #3498db;
}

/* Mejorar el espaciado de las tarjetas */
.candidate-card {
    padding: 20px;
    height: 200px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.candidate-card .d-flex {
    margin-bottom: 15px;
}

.candidate-card .text-center {
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}

.form-label {
    font-size: 14px;
    font-weight: 500;
    margin-top: 8px;
    margin-bottom: 0;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Contador de votos marcados
    let voteCount = 0;
    const checkboxes = document.querySelectorAll('.vote-checkbox');
    const totalCandidates = checkboxes.length;
    
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if (this.checked) {
                voteCount++;
            } else {
                voteCount--;
            }
            
            // Actualizar el contador en el título
            updateVoteCounter();
        });
    });

    function updateVoteCounter() {
        const titleElement = document.querySelector('.text-muted');
        if (titleElement) {
            titleElement.textContent = `Boleta: ${voteCount}/${totalCandidates}`;
        }
    }

    // Form submission
    const form = document.getElementById('voteForm');
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Contar votos marcados
        const checkedVotes = document.querySelectorAll('.vote-checkbox:checked').length;
        
        if (checkedVotes === 0) {
            alert('Debe marcar al menos un voto');
            return;
        }
        
        // Convertir checkboxes a valores numéricos para el backend
        checkboxes.forEach(checkbox => {
            if (checkbox.checked) {
                checkbox.value = "1";
            } else {
                checkbox.value = "0";
            }
        });
        
        // Submit the form
        this.submit();
    });
});
</script>
@endsection
