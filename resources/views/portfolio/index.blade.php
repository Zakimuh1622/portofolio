<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Portofolio - Muh Zaki</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="style.css" />
</head>
<body class="bg-gray-900 text-white">
  <nav class="bg-gray-800 p-4 flex justify-center space-x-6">
    <a href="{{ url('/') }}" class="hover:text-blue-400">Home</a>
    <a href="{{ url('/about') }}" class="hover:text-blue-400">About</a>
    <a href="{{ url('/contact') }}" class="hover:text-blue-400">Contact</a>
  </nav>

  <section class="flex flex-col items-center justify-center text-center py-32">
    <img src="{{ asset('assets/img/foto.jpg') }}" alt="Foto profil" class="w-40 h-40 rounded-full border-4 border-blue-500 shadow-lg mb-6" />
    <h1 class="text-4xl font-bold mb-2">{{ $name }}</h1>
    <p class="text-lg text-gray-300">{{ $title }}</p>
  </section>

  <footer class="bg-gray-800 text-center py-4 text-gray-400">
    © 2025 Muh Zaki
  </footer>
</body>
</html>