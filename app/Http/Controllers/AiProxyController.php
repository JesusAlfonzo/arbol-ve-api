<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiProxyController extends Controller
{
    public function sendMessage(Request $request)
    {
        // 2. La validación se llama desde la instancia $request
        $request->validate([
            'prompt' => 'required|string'
        ]);

        // Hacer la petición al VPS
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('VPS_AI_API_KEY'),
            'Accept'        => 'application/json',
        ])->post(env('VPS_AI_URL'), [
            'prompt' => $request->prompt 
        ]);

        // Devolver la respuesta al frontend
        if ($response->successful()) {
            return response()->json($response->json());
        }

        // Manejo de errores
        return response()->json(['error' => 'Error al conectar con la IA'], $response->status());
    }
}