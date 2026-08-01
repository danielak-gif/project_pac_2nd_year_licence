<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;

class AnalyseEscaleController extends Controller
{
    public function  store(Request $request)
    {
        $response = ['error' => 'Fichier introuvable'];
        if ($request->file('televerser')->isValid())
        {
            $file = $request->file('televerser');

            $response = Http::attach('televerser',fopen($file->getRealPath(), 'r'))->accept('application/json')->post('http://127.0.0.1:8001/preprocessing')->json();   
        }

        return response()->json($response);
    }
}
