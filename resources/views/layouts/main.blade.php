<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    {{-- Tailwind --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Styling tambahan --}}
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
</head>
<body class="bg-gray-900 text-white">

    <nav class="bg-gray-800 py-4 flex justify-center space-x-6">
        <a href="/" class="hover:text-blue-400">Home</a>
        <a href="/about" class="hover:text-blue-400">About</a>
        <a href="/projects" class="hover:text-blue-400">Projects</a>
        <a href="/contact" class="hover:text-blue-400">Contact</a>
    </nav>

    <main class="max-w-3xl mx-auto py-10">
        @yield('content')
    </main>

</body>
</html>
