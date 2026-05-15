<?php

namespace App\Http\Controllers;

use App\Models\President;
use Illuminate\Http\Request;

class PresidentController extends Controller
{
    public function pruebas()
    {
        // Buscamos al presidente con ID 1 (siguiendo tu ejemplo de find(5))
        $president = President::find(1);

        // Validación exacta como la de tu ejemplo de aprendices
        if (! $president) {
            return response()->json(['message' => 'President not found'], 404);
        }

        // Retornamos el array con el presidente y su equipo relacionado
        return [
            'president' => $president,
            'team' => $president->team
        ];
    }

    
}
