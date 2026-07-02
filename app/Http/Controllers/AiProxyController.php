<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiProxyController extends Controller
{
    public function sendMessage(Request $request)
    {
        // 1. Validar el prompt
        $request->validate([
            'prompt' => 'required|string'
        ]);

        // 2. Hacer la petición al VPS (con timeout integrado)
        $response = Http::timeout(60)
            ->withHeaders([
                'Authorization' => 'Bearer ' . env('VPS_AI_API_KEY'),
                'Accept'        => 'application/json',
            ])->post(env('VPS_AI_URL'), [
                'prompt' => $request->prompt
            ]);

        // 3. Devolver la respuesta al frontend
        if ($response->successful()) {
            return response()->json($response->json());
        }

        // 4. Manejo de errores
        return response()->json(['error' => 'Error al conectar con la IA'], $response->status());
    }
}