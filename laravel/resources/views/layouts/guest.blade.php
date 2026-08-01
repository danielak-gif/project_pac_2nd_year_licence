<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Auth</title>
        <link rel="stylesheet" href="css/global.css">
        <link rel="stylesheet" href="css/auth.css">
        <script src="https://kit.fontawesome.com/946dc78c73.js" crossorigin="anonymous"></script>
        <script>
            function suivant(enCours, suivant, limite)
            {
                if (enCours.value.length == limite)
                    document.code[suivant].focus();
            }
        </script>
        
</head>
<body class="mCenter flex space-around">
    {{ $slot }}
</body>

</html>
