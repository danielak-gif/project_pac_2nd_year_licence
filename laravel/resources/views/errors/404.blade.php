<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>404 Error</title>
    <style>

        body {
            background: linear-gradient(to bottom, #1B7A9E 28%, #0A2E4D 93%);
            min-height: 100vh;
        }

        .frame1, .frame2{
            width: 400px;
            height:400px; 
        }

        .fondu {
            margin-left: 40px;
        }
        
        .flex {
            display: flex;
        }
        .toColumn {
            flex-direction: column;
        }

        .mCenter{
            align-items:center;
            justify-content:center;
        }
        
        h1 {
            font: bold 72px/1.4 'Montserrat', sans-serif; 
            margin-bottom : 10px;
        }

        h2,button {
            font: bold 24px/1.4  'Montserrat', sans-serif;
        }

        button {
            border-radius: 30px;
            border: none;
            background-color: #00A8E8;
            padding: 20px 45px;
        }

    </style>
</head>
<body class="flex toColumn">
    <div class="fondu flex mCenter">
        <img src="images/bateau_en_rade.svg" alt="le_frame" class="frame1">
        <img src="images/bateau_au_quai.svg" alt="le_frame" class="frame1">
    </div>
    <div class="flex to mCenter toColumn">
        <h1>Oups</h1>
        <h2>Connexion perdue</h2>
        <button type="reset">Actualiser</button>
    </div>
    
    
</body>
</html>