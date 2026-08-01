<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Reader\IReadFilter as IReaderFilter;

class HeaderOnlyFilter implements IReaderFilter 
{
    public  function readCell($columnAddress, $row, $worksheetName = '')
    {
        return $row === 1;
    }
}

class SendingFileController extends Controller
{
    public function upload(Request $request)
    {
        if (!$request->hasFile('televerser')){
            return response()->json(['error' => 'Aucun fichier fourni'], 400);
        } 

        
        $file = $request->file('televerser');
        $realPath = $file->getRealPath();

        // detection de l'extension
        $extension = strtolower($file->getClientOriginalExtension());


        # Traitement ulta rapide si le fichier est un csv

        if (in_array($extension, ['csv', 'txt'])) {
            $handle =  fopen($realPath, 'r');

            if (!$handle){
                return response()->json(['error' => 'Impossible de lire le fichier CSV'], 500);
            }

            // supression éventuelle du BOM UTF-8
            $bom = fread($handle, 3);
            if ($bom !== "\xEF\xBB\xBF"){
                rewind($handle);
            }

            $premiereLigneBrute = fgets($handle);

            $delimiter = null;
            if (str_contains($premiereLigneBrute, ',')) {
                $delimiter = ',';
            } elseif (str_contains($premiereLigneBrute, ';')) {
                $delimiter = ";";
            }  elseif (str_contains($premiereLigneBrute, '\t')) {
                $delimiter = "\t";
            }

            if (!$delimiter) {
                fclose($handle);
                return response()->json([
                    'error' => 'Format CSV invalide. Le séparateur doit être une virgule (,) ou un point virgule (;)'
                ], 400);
            }

            fseek($handle, ($bom === "\xEF\xBB\xBF") ? 3 : 0 );
            $colonnes = fgetcsv($handle, 0, $delimiter);
            fclose($handle);

            if (!$colonnes) {
                return response()->json(['error' => 'Le fichier CSV est vide'], 400);
            }

            // nettoyage des espaces autour des noms des colonnes
            $colonnes = array_map(function($col) {
                return trim((string)$col);
            }, $colonnes);
    


            return response()->json(array_values(array_filter($colonnes, 'strlen')));
        }


            # CAS POUR le traitement pour les fichiers Excel


        if (in_array($extension, ['xlsx', 'xls'])) {
            try {
                $typeFichier  = IOFactory::identify($realPath);
                $lecteur = IOFactory::createReader($typeFichier);

                // Appliquer des filters pour eviter le plantage mémoire
                $lecteur->setReadDataOnly(true);
                $lecteur->setReadFilter(new HeaderOnlyFilter()); 

                $spreadsheet = $lecteur->load($realPath);
                $worksheet = $spreadsheet->getActiveSheet();

                // recuperation de la plus haute colonne remplie
                $highestColumn = $worksheet->getHighestDataColumn();

                // on extrait directement la plage A1:XX1 sous forme de tableau PHP
                $ligneMatrice = $worksheet->rangeToArray(
                    'A1:' . $highestColumn . '1',
                    null, 
                    true,
                    true, 
                    false
                );

                //Libérer de l'espace mémoire explicitement
                $spreadsheet->disconnectWorksheets();
                unset($spreadheet);

                $colonnes = isset($ligneMatrice[0]) ? $ligneMatrice[0] : [];

                // Nettoyage des valeurs
                $colonnesPropres = [];
                foreach ($colonnes as $valeur) {
                    $valeurClean = trim((string)$valeur);
                    if ($valeurClean !== '') {
                        $colonnesPropres[] = $valeurClean;
                    }
                }
                    
                return response()->json($colonnesPropres);
            } catch (\Exception $e) {
                return  response()->json([
                    'error' => 'Erreur lors de la lecture du fichier Excel : ' . $e->getMessage()
                    ], 500);
            }
        }

        # Cas où le format est non supporté

        return response()->json([
            'error' => "Le fichier n'est ni un fichier Ecel (.xlsx, .xls) ni un CSV"
        ], 400);
    }
}