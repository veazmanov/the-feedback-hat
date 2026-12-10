<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ isset($title) ? $title.' · ' : '' }}the feedback hat</title>
    <script>
        (function () {
            var t = localStorage.getItem('theme');
            if (t === 'dark' || (!t && matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col font-sans antialiased">
    <main class="flex-1 w-full max-w-2xl mx-auto px-5 py-10">
        @yield('content')
    </main>
    <footer class="w-full max-w-2xl mx-auto px-5 py-6 text-sm text-muted flex gap-2 items-center">
        <a href="{{ route('about') }}" class="hover:text-ink">About</a>
        <span>·</span>
        <a href="{{ route('privacy') }}" class="hover:text-ink">Privacy</a>
        <span>·</span>
        <button type="button" data-theme-toggle class="hover:text-ink cursor-pointer">Light/dark</button>
    </footer>
</body>
</html>
