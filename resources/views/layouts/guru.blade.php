<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>@yield('title', 'Dashboard Guru')</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 select-none">

<div class="flex min-h-screen">

  <!-- 🔥 SIDEBAR -->
  <aside class="w-64 bg-gradient-to-b from-purple-500 to-indigo-600 text-white p-5">

    <!-- Logo -->
    <h2 class="text-2xl font-bold mb-8">👩‍🏫 Guru Panel</h2>

    <!-- Menu -->
    <nav class="flex flex-col gap-3">

      <a href="/guru/dashboard" class="px-4 py-2 rounded-lg hover:bg-white/20 transition">
        📊 Dashboard
      </a>

      <a href="/guru/lihatsiswa" class="px-4 py-2 rounded-lg hover:bg-white/20 transition">
        👨‍🎓 Siswa
      </a>

      <a href="/guru/kelola-materi" class="px-4 py-2 rounded-lg hover:bg-white/20 transition">
        📚 Materi
      </a>

      <a href="/guru/kelola-soal" class="px-4 py-2 rounded-lg hover:bg-white/20 transition">
        📝 Soal
      </a>
      
      <a href="/guru/kelola-quest" class="px-4 py-2 rounded-lg hover:bg-white/20 transition">
        🗺️ Quest
      </a>

      <a href="/guru/kelola-game" class="px-4 py-2 rounded-lg hover:bg-white/20 transition">
        🎮 Game
      </a>
      
      <a href="/guru/kelola-shop" class="px-4 py-2 rounded-lg hover:bg-white/20 transition">
        🛒 Shop
      </a>

      <a href="/guru/kelola-event" class="px-4 py-2 rounded-lg hover:bg-white/20 transition">
        🎉 Event
      </a>

      <a href="/guru/laporan" class="px-4 py-2 rounded-lg hover:bg-white/20 transition">
        📈 Laporan
      </a>


    </nav>

  </aside>

  <!-- 👉 CONTENT -->
  <div class="flex-1 flex flex-col">

    <!-- 🔝 TOPBAR -->
    <header class="bg-white shadow px-6 py-4 flex justify-between items-center">

    </nav>

  </aside>

  <!-- 👉 CONTENT -->
  <div class="flex-1 flex flex-col">

    <!-- 🔝 TOPBAR -->
    <header class="bg-white shadow px-6 py-4 flex justify-between items-center">

      <h1 class="text-xl font-semibold">@yield('title')</h1>

      <div class="relative">
        <!-- BUTTON -->
        <button onclick="toggleDropdown()" 
            class="flex items-center gap-2 bg-white/10 px-3 py-2 rounded-lg hover:bg-white/20">
            👤 <span>{{ auth()->user()->name }}</span>
        </button>

        <!-- DROPDOWN -->
        <div id="dropdownMenu"
            class="hidden absolute right-0 mt-2 w-40 bg-white text-gray-700 rounded-xl shadow-lg border">

            <div class="p-3 border-b text-sm text-gray-500">
                {{ auth()->user()->email }}
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    onclick="return confirm('Yakin mau logout?')"
                    class="w-full text-left px-4 py-2 hover:bg-red-100 text-red-500">
                    🚪 Logout
                </button>
            </form>

        </div>

      </div>

    </header>

    <!-- 📦 MAIN -->
    <main class="p-6">
      @yield('content')
    </main>

  </div>

</div>
<script>
function toggleDropdown() {
    document.getElementById('dropdownMenu').classList.toggle('hidden');
}

// klik luar → tutup dropdown
window.addEventListener('click', function(e) {
    const dropdown = document.getElementById('dropdownMenu');
    const button = e.target.closest('button');

    if (!e.target.closest('#dropdownMenu') && !button) {
        dropdown.classList.add('hidden');
    }
});
</script>
</body>
</html>