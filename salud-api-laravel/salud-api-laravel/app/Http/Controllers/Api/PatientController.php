<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PatientController extends Controller
{
    use ApiResponse;

    public function me(Request $request): JsonResponse
    {
        try {
            $patient = $request->user()->load([
                'medicalRecords' => fn ($query) => $query->orderByDesc('date')->orderByDesc('id'),
                'medicalRecords.doctor:id,name,email',
            ]);

            return $this->successResponse(
                $patient,
                'Datos médicos e historial obtenidos correctamente.'
            );
        } catch (\Throwable $e) {
            return $this->errorResponse(
                'Error al consultar los datos del paciente.',
                500,
                $e->getMessage()
            );
        }
    }

    public function updateBiometrics(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'weight' => 'sometimes|numeric|min:1|max:500',
                'height' => 'sometimes|numeric|min:30|max:260',
            ]);

            if (empty($validated)) {
                return $this->errorResponse(
                    'Debes enviar al menos el peso (weight) o la altura (height).',
                    422
                );
            }

            $patient = $request->user();
            $patient->update($validated);

            return $this->successResponse(
                $patient->fresh(),
                'Datos biométricos actualizados correctamente.'
            );
        } catch (ValidationException $e) {
            return $this->errorResponse('Error de validación.', 422, $e->errors());
        } catch (\Throwable $e) {
            return $this->errorResponse(
                'Error al actualizar los datos biométricos.',
                500,
                $e->getMessage()
            );
        }
    }
}
