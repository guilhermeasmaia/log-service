<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Log;

class LogController extends Controller
{
    public function store(Request $request)
    {
        $log = Log::create([
        'acao' => $request->acao,
        'detalhe' => $request->detalhe,
        'usuarioId' => $request->usuarioId
    ]);

    return response()->json([
        'message' => 'Log registrado com sucesso',
        'data' => $log
    ], 201)
    ->header('Access-Control-Allow-Origin', '*')
    ->header('Access-Control-Allow-Methods', 'POST, GET, OPTIONS')
    ->header('Access-Control-Allow-Headers', '*');
    }
}