<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Blog Pribadi' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .font-heading { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-blush-pink/20">

    <div class="bg-blush-purple text-white text-center text-xs py-2">
        ✨ Selamat membaca & jangan lupa tinggalkan komentar ✨
    </div>

    <nav class="bg-white shadow-sm p-4 flex justify-between items-center sticky top-0 z-10">
        <a href="{{ route('public.index') }}" class="font-heading text-2xl font-bold text-blush-rose">
            Blog Pribadi 🌸
        </a>

        @auth
            <a href="{{ route('dashboard') }}" class="bg-blush-blue text-white px-4 py-2 rounded-full text-sm font-medium hover:opacity-90">
                Dashboard
            </a>
        @else
            <div class="flex gap-3">
                <a href="{{ route('login') }}" class="px-4 py-2 rounded-full text-sm font-medium text-blush-rose">Login</a>
                <a href="{{ route('register') }}" class="bg-blush-rose text-white px-4 py-2 rounded-full text-sm font-medium hover:opacity-90">Register</a>
            </div>
        @endauth
    </nav>

    <main class="max-w-5xl mx-auto py-8 px-4">
        {{ $slot }}
    </main>

    <footer class="text-center text-gray-400 text-xs py-8">
        Dibuat dengan 💜 untuk Project UAS Pemrograman Web Lanjut
    </footer>

</body>
</html>