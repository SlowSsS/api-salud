<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MedicalRecord;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class DoctorController extends Controller
{
    use ApiResponse;

    public function listPatients(): JsonResponse
    {
        try {
            $patients = User::where('role', 'paciente')
                ->withCount('medicalRecords')
                ->orderBy('id')
                ->get();

            return $this->successResponse(
                $patients,
                'Listado de pacientes obtenido correctamente.'
            );
        } catch (\Throwable $e) {
            return $this->errorResponse(
                'Error al obtener el listado de pacientes.',
                500,
                $e->getMessage()
            );
        }
    }

    public function showPatient(int $id): JsonResponse
    {
        try {
            $patient = User::where('id', $id)
                ->where('role', 'paciente')
                ->with([
                    'medicalRecords' => fn ($query) => $query->orderByDesc('date')->orderByDesc('id'),
                    'medicalRecords.doctor:id,name,email',
                ])
                ->first();

            if (!$patient) {
                return $this->errorResponse('Paciente no encontrado.', 404);
            }

            return $this->successResponse(
                $patient,
                'Ficha médica e historial completo del paciente obtenidos correctamente.'
            );
        } catch (\Throwable $e) {
            return $this->errorResponse(
                'Error al consultar la ficha del paciente.',
                500,
                $e->getMessage()
            );
        }
    }

    public function addMedicalRecord(Request $request, int $id): JsonResponse
    {
        try {
            $patient = User::where('id', $id)
                ->where('role', 'paciente')
                ->first();

            if (!$patient) {
                return $this->errorResponse('Paciente no encontrado.', 404);
            }

            $validated = $request->validate([
                'date' => 'required|date',
                'diagnosis' => 'required|string|max:255',
                'treatment' => 'required|string',
                'notes' => 'nullable|string',
            ]);

            $record = MedicalRecord::create([
                'patient_id' => $patient->id,
                'doctor_id' => $request->user()->id,
                'date' => $validated['date'],
                'diagnosis' => $validated['diagnosis'],
                'treatment' => $validated['treatment'],
                'notes' => $validated['notes'] ?? null,
            ]);

            return $this->successResponse(
                $record->load(['doctor:id,name,email', 'patient:id,name,email']),
                'Nueva entrada añadida al historial médico.',
                201
            );
        } catch (ValidationException $e) {
            return $this->errorResponse('Error de validación.', 422, $e->errors());
        } catch (\Throwable $e) {
            return $this->errorResponse(
                'Error al añadir la entrada al historial médico.',
                500,
                $e->getMessage()
            );
        }
    }

    public function updateAllergies(Request $request, int $id): JsonResponse
    {
        try {
            $patient = User::where('id', $id)
                ->where('role', 'paciente')
                ->first();

            if (!$patient) {
                return $this->errorResponse('Paciente no encontrado.', 404);
            }

            $validated = $request->validate([
                'allergies' => 'present|nullable|string',
            ]);

            $patient->update([
                'allergies' => $validated['allergies'],
            ]);

            return $this->successResponse(
                $patient->fresh(),
                'Alergias del paciente actualizadas correctamente.'
            );
        } catch (ValidationException $e) {
            return $this->errorResponse('Error de validación.', 422, $e->errors());
        } catch (\Throwable $e) {
            return $this->errorResponse(
                'Error al actualizar las alergias del paciente.',
                500,
                $e->getMessage()
            );
        }
    }
}
