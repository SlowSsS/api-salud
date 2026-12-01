<?php

namespace Database\Seeders;

use App\Models\MedicalRecord;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $doctor = User::create([
            'name' => 'Dra. Elena Martínez',
            'email' => 'medico@salud.es',
            'password' => Hash::make('Password123!'),
            'role' => 'medico',
        ]);

        $patient1 = User::create([
            'name' => 'Carlos Ruiz',
            'email' => 'carlos@salud.es',
            'password' => Hash::make('Password123!'),
            'role' => 'paciente',
            'weight' => 78.50,
            'height' => 176.00,
            'allergies' => 'Penicilina, polen de gramíneas',
        ]);

        $patient2 = User::create([
            'name' => 'Lucía Gómez',
            'email' => 'lucia@salud.es',
            'password' => Hash::make('Password123!'),
            'role' => 'paciente',
            'weight' => 62.00,
            'height' => 165.00,
            'allergies' => 'Ninguna conocida',
        ]);

        MedicalRecord::create([
            'patient_id' => $patient1->id,
            'doctor_id' => $doctor->id,
            'date' => '2025-10-12',
            'diagnosis' => 'Hipertensión arterial leve',
            'treatment' => 'Dieta hiposódica, ejercicio moderado y control semanal de tensión',
            'notes' => 'Revisión programada en 3 meses.',
        ]);

        MedicalRecord::create([
            'patient_id' => $patient1->id,
            'doctor_id' => $doctor->id,
            'date' => '2026-01-18',
            'diagnosis' => 'Control de tensión estable',
            'treatment' => 'Mantener pauta actual',
            'notes' => 'Valores dentro de rango normal (122/78 mmHg).',
        ]);

        MedicalRecord::create([
            'patient_id' => $patient2->id,
            'doctor_id' => $doctor->id,
            'date' => '2026-02-05',
            'diagnosis' => 'Faringitis aguda',
            'treatment' => 'Ibuprofeno 400mg cada 8 horas durante 5 días e hidratación',
            'notes' => 'Sin fiebre al momento de la consulta.',
        ]);
    }
}
