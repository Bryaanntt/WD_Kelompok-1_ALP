@props([
    'title' => 'C-Metric — Pelaporan Jejak Karbon Perusahaan',
])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-surface text-on-surface font-sans antialiased selection:bg-primary-container selection:text-on-primary-container">
    @include('partials.navbar')
    @include('partials.alerts')

    <main class="flex-1">
        {{ $slot }}
    </main>

    @include('partials.footer')
</body>
</html>
