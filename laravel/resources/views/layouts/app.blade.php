<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://kit.fontawesome.com/946dc78c73.js" crossorigin="anonymous"></script>
    @vite('resources/js/upload.js')
    @vite('resources/js/config-user')
    <title>The page</title>
</head>
<body>
    {{-- HEADER --}}
    <x-header></x-header>

   {{-- CONTENT --}} 
    <main>
        {{ $slot }}
    </main>

    {{-- FOOTER --}}
    <x-footer></x-footer>
</body>
</html>