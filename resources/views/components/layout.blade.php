@props(['title' => 'R.A. Kartini'])

<!DOCTYPE html>
<html lang="en" data-theme="cupcake">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title }}</title>
        @vite('resources/css/app.css')
    </head>
    <body>
        <x-header />

        <main>
            {{ $slot }}
        </main>

        <x-footer />
    </body>
</html>
