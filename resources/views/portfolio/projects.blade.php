<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Proyek Saya - Muh Zaki</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <h1>proyek saya</h1>
    <nav>
      <a href="{{ url('/') }}">Home</a>
      <a href="{{ url('/about') }}">About</a>
      <a href="{{ url('/contact') }}">Contact</a>
      <a href="{{ url('/projects') }}">Projects</a>
    </nav>
  </header>

  <main>
    <section>
      <h2>My Projects</h2>
      <ul>
        @foreach ($projects as $p)
        <li>🌐 {{ $p['name'] }} ({{ $p['year'] }})</li>
        <li>🛒 {{ $p['name'] }} ({{ $p['year'] }})</li>
        <li>📱 {{ $p['name'] }} ({{ $p['year'] }})</li>
        @endforeach
      </ul>
    </section>
  </main>

  <footer>
    <p>© 2025 Muh Zaki</p>
  </footer>
</body>
</html>