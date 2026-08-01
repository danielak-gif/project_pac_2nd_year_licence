<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function new_project(Request $request) {
        $newyear = $request->project;
        return view('project.index', compact('newyear')); 
    }

   public function store(Request $request)
    {
        // Validation renforcée pour éviter les rejets de type MIME CSV
        $request->validate([
            'file' => [
                'required',
                'file',
                'max:10240',
                'mimetypes:text/plain,text/csv,text/x-csv,application/csv,application/vnd.ms-excel'
            ]
        ]);

        // Sauvegarde dans storage/app/public/csv/export.csv
        $request->file('file')->storeAs('csv', 'export.csv', 'public');

        return response()->json([
            'status' => 'success',
            'message' => 'Fichier CSV reçu et enregistré avec succès'
        ], 200);
    }

    public function show()
    {
        $relativePath = 'csv/export.csv';

        if (!Storage::disk('public')->exists($relativePath)) {
            return response()->json(['error' => 'Aucun fichier trouvé'], 404);
        }

        $fullPath = Storage::disk('public')->path($relativePath);
        $rows = array_map('str_getcsv', file($fullPath));

        return view('/project/month', ['rows' => $rows]);
    }
}
