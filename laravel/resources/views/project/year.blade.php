<!DOCTYPE html>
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
            background: var(--greyish-blue) no-repeat; 
            height: 100vh; 
            display: table; 
            width: 100vw;
        " 
        
    >
        <div class="flex toColumn aligncenter">
            <form action="" id="uploadfile"  method="POST" enctype="multipart/form-data" acceptcharset="utf-8" class="flex toColumn aligncenter gap20 form-televerser w600 ">
                @csrf
                <span class="televerser_lbl" >
                    <label for="" class="title1-desktop wh-cl">TELEVERSER VOTRE FICHIER ICI (xlsx ou csv)</label>
                </span>
                <input type="file" class="televerser_file" name="televerser" id="televerser">
                <button type="submit" class="wh-cl submit-televerser">CONFIRMER</button>
            </form>

            <div style="display: flex; align-items: center; justify-content: center; flex-direction: column; margin: 20px;"> 
                <p>Info</p>
                <p>Votre fichier doit au moins contenir des noms de colonnes : "numero_IMO", "nom_navire",  "type_navire", "volume_marchandise",  "nationalite_pavillon", "type_cargaison", "agent_maritime",  "poste_a_quai_prevu", "poste_a_quai_reel", "date_arrivee_rade", "date_depart_rade", "temps_attente_rade"</p></div>
            <div id="textmapping" name="textmapping"></div>
            {{--  les correspondances --}}
            <div id ="CAS1" style="margin-bottom: 120px;">
                <div id="cas1" name="cas1"></div>
                <div id="cas1submit" name="cas1submit" style="display: flex; justify-content: center; align-items: center;"></div>
            </div>
            </div>
        </div>      
    </body>
</html>