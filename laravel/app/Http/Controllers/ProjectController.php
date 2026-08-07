<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function new_project(Request $request) {
        $newyear = $request->project;
        $changeview = $request->voir;
        return view('project.index', compact('newyear', 'changeview')); 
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

        
        $file = $request->file('file');

        $filename = $file->getClientOriginalName();

        $file->storeAs('csv', $filename, 'public');


        return response()->json([
            'status' => 'success',
            'message' => 'Fichier {$filename} reçu et enregistré avec succès'
        ], 200);
    }

  public function show(Request $request)
{
    // 1. On force le format à 2 chiffres (ex: 1 devient "01", "01" reste "01")
    $paramMois = $request->query('mois', '01');
    $mois = sprintf("%02d", (int)$paramMois);

    // 2. Chemin du fichier dans le disk public
    $relativePath = "csv/predictions_mois_{$mois}.csv";

    // 3. Vérification de l'existence du fichier
    if (!Storage::disk('public')->exists($relativePath)) {
        return view('project.month', [
            'rows' => [],
            'mois_actuel' => $mois,
            'error' => "Aucune donnée disponible pour le mois {$mois} (fichier : predictions_mois_{$mois}.csv non trouvé)."
        ]);
    }

    // 4. Lecture sécurisée via le chemin absolu du storage public
    $fullPath = Storage::disk('public')->path($relativePath);
    
    // On vérifie que le fichier n'est pas vide avant de le lire
    if (filesize($fullPath) === 0) {
        return view('project.month', [
            'rows' => [],
            'mois_actuel' => $mois,
            'error' => "Le fichier pour le mois {$mois} existe mais il est vide."
        ]);
    }

    $rows = array_map('str_getcsv', file($fullPath));

    return view('project.month', [
        'rows' => $rows,
        'mois_actuel' => $mois,
    ]);
}
}
