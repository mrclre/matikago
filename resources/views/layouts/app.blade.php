<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'MatikaGo')</title>

  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Font -->
  <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Nunito:wght@700;800;900&display=swap" rel="stylesheet">

  @stack('styles')
</head>

<body class="bg-slate-900 text-white">

  {{-- Content --}}
  <main class="pt-24 relative">
    @yield('content')
  </main>

  {{-- Global Audio --}}
  <audio id="bgAudio" loop>
    <source src="{{ asset('audio/bg-music.mp3') }}" type="audio/mpeg">
  </audio>

  @stack('scripts')
</body>
</html>