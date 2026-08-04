{{-- <!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Year</title>
        <link rel="stylesheet" href="css/global.css">
        <link rel="stylesheet" href="css/style.css">
        @vite('resources/js/upload.js')
    </head>
    <body  
        style="
            background: var(--deep-ocean) no-repeat; 
            height: 100vh; 
            display: table; 
            width: 100vw;
        " 
        
    >
        <div class="form-televerser config-user-lbl flex mCenter" >
            <label for="" class="title1-desktop wh-cl ">Visualiser les données</label>
        </div>
        </div class="flex toColumn ">
            <div style="background-color: var(--anthracite-grey); width: auto; height: 180px; display: flex; flex-direction: column; align-items: center;justify-content: center; margin-top: 100px; border-radius: 12px; "  >
                <p class=" title2-desktop wh-cl">***  PREDICTION  ***</p>
                <button type="submit" class="wh-cl submit-televerser">CLIQUER POUR CONTINUER</button>
            </div>
            <br><br><br>
            <div style="background-color: var(--anthracite-grey); width: auto; height: 180px; display: flex; flex-direction: column; align-items: center;justify-content: center; margin-top: 100px; border-radius: 12px; "  >
                <p class=" title2-desktop wh-cl">*** EXPORTER LA PREDICTION  ***</p>
                <button type="submit" class="wh-cl submit-televerser">CLIQUER POUR CONTINUER</button>
            </div>

        </div>
        
       
        
        
    </body>
</html> --}}

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visualisation du fichier CSV</title>
    <style>
        .thisbody {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f4f6f9;
            
        }
        h1 {
            color: #2c3e50;
        }
        .table-container {
            overflow-x: auto;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            padding: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px 15px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #3498db;
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
    </style>
</head>
<body class="thisbody">

    <h1>Données du fichier CSV {{  isset($mois_actuel) ? '- Mois '.$mois_actuel  : ""}}</h1>

    @if (isset($error))
        <div style="color:red; background-color: #ffe6e6; padding: 10px;">
            {{$error }}
        </div>
    @endif
    
    <div class="table-container">
        @if(!empty($rows) && count($rows) > 0)
            <table>
                <thead>
                    <tr>
                        {{-- On extrait la première ligne pour afficher les en-têtes des colonnes --}}
                        @foreach($rows[0] as $columnName)
                            <th>{{ $columnName }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    {{-- On boucle sur les lignes suivantes pour afficher les données --}}
                    @foreach(array_slice($rows, 1) as $row)
                        <tr>
                            @foreach($row as $cell)
                                <td>{{ $cell }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>Le fichier CSV est vide ou ne contient aucune donnée.</p>
        @endif
    </div>

</body>
</html>