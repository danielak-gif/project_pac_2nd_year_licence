<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verification de l'email</title>
</head>
<body>
    
    <h1>Bonjour  {{ $user['nom'] }}  {{ $user['prenom'] }}</h1>
    <br>
    <h2>
        <?php
            if (isset($_SESSION['thenewcode']))
            {
                echo "Votre nouveau mot de passe est  " . $_SESSION['thenewcode'];
            }
        ?>
    </h2> 
</body>
</html>

    
