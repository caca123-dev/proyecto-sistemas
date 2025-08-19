<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Election;
use App\Models\Candidate;
use App\Models\Mesa;
use App\Models\User;
use App\Models\Acta;
use App\Models\ActaResult;

class ElectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear elección
        $election = Election::create([
            'nombre' => 'Elecciones Generales 2025',
            'fecha' => '2025-08-20',
            'is_active' => true
        ]);

        // Crear candidatos
        $candidates = [
            [
                'nombre' => 'Candidato A',
                'sigla' => 'PARTIDO A',
                'color_hex' => '#2c3e50'
            ],
            [
                'nombre' => 'Candidato B',
                'sigla' => 'PARTIDO B',
                'color_hex' => '#95a5a6'
            ],
            [
                'nombre' => 'Candidato C',
                'sigla' => 'PARTIDO C',
                'color_hex' => '#e74c3c'
            ],
            [
                'nombre' => 'Candidato 2',
                'sigla' => 'PARTIDO 2',
                'color_hex' => '#3498db'
            ],
            [
                'nombre' => 'Candidato 3',
                'sigla' => 'PARTIDO 3',
                'color_hex' => '#f39c12'
            ],
            [
                'nombre' => 'Candidato 4',
                'sigla' => 'PARTIDO 4',
                'color_hex' => '#9b59b6'
            ],
            [
                'nombre' => 'Candidato 5',
                'sigla' => 'PARTIDO 5',
                'color_hex' => '#1abc9c'
            ],
            [
                'nombre' => 'Candidato 6',
                'sigla' => 'PARTIDO 6',
                'color_hex' => '#34495e'
            ],
            [
                'nombre' => 'Candidato 7',
                'sigla' => 'PARTIDO 7',
                'color_hex' => '#e67e22'
            ],
            [
                'nombre' => 'Candidato 8',
                'sigla' => 'PARTIDO 8',
                'color_hex' => '#16a085'
            ],
            [
                'nombre' => 'Candidato 9',
                'sigla' => 'PARTIDO 9',
                'color_hex' => '#8e44ad'
            ],
            [
                'nombre' => 'Candidato 10',
                'sigla' => 'PARTIDO 10',
                'color_hex' => '#27ae60'
            ],
            [
                'nombre' => 'Candidato 11',
                'sigla' => 'PARTIDO 11',
                'color_hex' => '#d35400'
            ]
        ];

        foreach ($candidates as $candidateData) {
            Candidate::create([
                'election_id' => $election->id,
                'nombre' => $candidateData['nombre'],
                'sigla' => $candidateData['sigla'],
                'color_hex' => $candidateData['color_hex']
            ]);
        }

        // Crear mesa
        $mesa = Mesa::create([
            'codigo' => 'MESA-001',
            'recinto' => 'Escuela Primaria Central',
            'ciudad' => 'La Paz'
        ]);

        // Crear usuario
        $user = User::create([
            'name' => 'Juan Pérez',
            'email' => 'juan@example.com',
            'password' => bcrypt('password'),
            'username' => 'juanperez',
            'full_name' => 'Juan Pérez',
            'ci' => '12345678',
            'mesa_id' => $mesa->id,
            'role' => 'admin',
            'is_active' => true
        ]);

        // Crear algunas actas con votos
        $acta = Acta::create([
            'election_id' => $election->id,
            'mesa_id' => $mesa->id,
            'user_id' => $user->id,
            'blancos' => 15,
            'nulos' => 8,
            'observaciones' => 'Acta de prueba'
        ]);

        // Crear resultados de votos
        $voteResults = [
            ['candidate_id' => 1, 'votos' => 3450230],
            ['candidate_id' => 2, 'votos' => 3140123],
            ['candidate_id' => 3, 'votos' => 1241234],
            ['candidate_id' => 4, 'votos' => 890123],
            ['candidate_id' => 5, 'votos' => 567890],
            ['candidate_id' => 6, 'votos' => 456789],
            ['candidate_id' => 7, 'votos' => 345678],
            ['candidate_id' => 8, 'votos' => 234567],
            ['candidate_id' => 9, 'votos' => 123456],
            ['candidate_id' => 10, 'votos' => 98765],
            ['candidate_id' => 11, 'votos' => 87654],
            ['candidate_id' => 12, 'votos' => 76543],
            ['candidate_id' => 13, 'votos' => 65432]
        ];

        foreach ($voteResults as $result) {
            ActaResult::create([
                'acta_id' => $acta->id,
                'candidate_id' => $result['candidate_id'],
                'votos' => $result['votos']
            ]);
        }
    }
}
