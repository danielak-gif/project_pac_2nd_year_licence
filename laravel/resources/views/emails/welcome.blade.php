<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenue sur notre site Waiting TIME Prediction</title>
</head>
<body>
    
    <h1>Bonjour  {{ $user['nom'] }}  {{ $user['prenom'] }}</h1>
    <h2>Compte créé avec succès</h2>
    <h2> Votre identifiant ou login :  {{ $user['login'] }}</h2>
    <h2>
        <?php
            if (isset($_SESSION['thecode']))
            {
                echo "Votre mot de passe " . $_SESSION['thecode'];
            }
        ?>
    </h2> 


    <a href="#">Accéder au site</a>
</body>
</html>

    
