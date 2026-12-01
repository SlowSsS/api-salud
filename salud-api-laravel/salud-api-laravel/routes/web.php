<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'success' => true,
        'message' => 'API del Servicio Público de Salud activa. Utiliza los endpoints bajo /api.',
        'data' => [
            'version' => '1.0.0',
        ],
    ]);
});
