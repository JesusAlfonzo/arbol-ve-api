<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WebsiteController extends Controller
{
    public function getWebsites()
    {
        // 1. Tomamos el ID desde el .env
        $sheetId = env('GOOGLE_SHEETS_ID');
        
        // 2. Nombre exacto de tu pestaña (respeta mayúsculas y minúsculas)
        $sheetName = 'Paginas'; 
        
        // 3. URL secreta de Google para exportar la pestaña a CSV
        $url = "https://docs.google.com/spreadsheets/d/{$sheetId}/gviz/tq?tqx=out:csv&sheet={$sheetName}";

        try {
            // Hacemos la petición nativa con Laravel
            $response = Http::get($url);

            if (!$response->successful()) {
                return response()->json(['error' => 'No se pudo leer la hoja de Google'], 500);
            }

            // Convertimos el texto CSV en un arreglo de líneas
            $csvData = $response->body();
            $lines = explode("\n", trim($csvData));

            // Extraemos la primera fila como los "títulos" (Categoría, URL, etc.)
            $headers = str_getcsv(array_shift($lines));

            $websites = [];

            // Recorremos el resto de las filas
            foreach ($lines as $line) {
                if (empty(trim($line))) continue;
                
                $row = str_getcsv($line);
                
                // Unimos los títulos con sus respectivos valores
                if (count($headers) === count($row)) {
                    $websites[] = array_combine($headers, $row);
                }
            }

            // Devolvemos todo limpio y en formato JSON al frontend
            return response()->json($websites);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Error interno', 'details' => $e->getMessage()], 500);
        }
    }
}