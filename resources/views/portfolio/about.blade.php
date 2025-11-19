<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tentang Saya - Muh Zaki</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="style.css" />
</head>
<body class="bg-gray-900 text-white">
  <nav class="bg-gray-800 p-4 flex justify-center space-x-6">
    <a href="{{ url('/') }}" class="hover:text-blue-400">Home</a>
    <a href="{{ url('/about') }}" class="hover:text-blue-400">About</a>
    <a href="{{ url('/contact') }}" class="hover:text-blue-400">Contact</a>
  </nav>

  <section class="max-w-3xl mx-auto py-20 text-center">
    <h1 class="text-3xl font-bold mb-4 text-blue-400">Tentang Saya</h1>
    <p class="text-gray-300 leading-relaxed">
       {{ $about }}
      <span class="text-blue-400">HTML</span>, <span class="text-blue-400">Tailwind CSS</span>, dan <span class="text-blue-400">JavaScript</span>.
       {{ $about }}
    </p>
  </section>

  <footer class="bg-gray-800 text-center py-4 text-gray-400">
    © 2025 Muh Zaki
  </footer>
</body>
</html>
