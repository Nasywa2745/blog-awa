<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .font-heading { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-blush-purple via-blush-pink to-blush-blue min-h-screen flex items-center justify-center p-4">

    <div class="w-full sm:max-w-md">
        <div class="text-center mb-6">
            <a href="{{ route('public.index') }}" class="font-heading text-3xl font-bold text-white">
                Blog Pribadi 🌸
            </a>
        </div>

        <div class="bg-white rounded-3xl shadow-lg px-8 py-8">
            {{ $slot }}
        </div>
    </div>

</body>
</html>