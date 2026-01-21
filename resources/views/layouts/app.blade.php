<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bengkel Koding</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans antialiased">
    <div class="min-h-screen">
        @include('layouts.navigation')

        <main>
            {{ $slot }} {{-- CUKUP PAKAI INI SAJA, HAPUS @YIELD JIKA ADA --}}
        </main>
    </div>
</body>
</html>