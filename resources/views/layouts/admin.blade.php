<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Dashboard Admin')</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

   @stack('styles')
</head>

<body class="bg-gray-100 select-none">

<div class="flex min-h-screen">

  <!-- 🔥 SIDEBAR -->
  <aside class="fixed top-0 left-0 h-screen w-64 bg-gradient-to-b from-indigo-500 to-purple-600 text-white p-5 overflow-y-auto">

    <!-- Logo -->
    <h2 class="text-2xl font-bold mb-8">⚙️ Admin Panel</h2>

    <!-- Menu -->
    <nav class="flex flex-col gap-3">

      <a href="/admin/dashboard" class="px-4 py-2 rounded-lg hover:bg-white/20 transition">
        📊 Dashboard
      </a>

      <a href="/admin/kelola-user" class="px-4 py-2 rounded-lg hover:bg-white/20 transition">
        👨‍🎓 Kelola User
      </a>
      
      <a href="/admin/materi" class="px-4 py-2 rounded-lg hover:bg-white/20 transition">
        📚 Materi
      </a>

      <a href="/admin/kelola-soal" class="px-4 py-2 rounded-lg hover:bg-white/20 transition">
        📝 Soal
      </a>

      <a href="/admin/game" class="px-4 py-2 rounded-lg hover:bg-white/20 transition">
        🎮 Game
      </a>

      <a href="/admin/kelola-quest" class="px-4 py-2 rounded-lg hover:bg-white/20 transition">
        🎯 Quest
      </a>

      <a href="/admin/kelola-badge" class="px-4 py-2 rounded-lg hover:bg-white/20 transition">
        🏆 Badge
      </a>

      <a href="/admin/event" class="px-4 py-2 rounded-lg hover:bg-white/20 transition">
        🎉 Event
      </a>

      <a href="/admin/shop" class="px-4 py-2 rounded-lg hover:bg-white/20 transition">
        🛒 Shop
      </a>

      <a href="/admin/laporan" class="px-4 py-2 rounded-lg hover:bg-white/20 transition">
        📈 Laporan
      </a>

    </nav>

  </aside>

  <!-- 👉 CONTENT -->
  <div class="flex-1 flex flex-col ml-64">

    <!-- 🔝 TOPBAR -->
    <header class="bg-white shadow px-6 py-4 flex justify-between items-center">

      <h1 class="text-xl font-semibold">@yield('title')</h1>

      <div class="relative">

    <!-- BUTTON -->
    <button onclick="toggleDropdown()" 
        class="flex items-center gap-2 bg-gray-100 px-3 py-2 rounded-lg hover:bg-gray-200">
        👤 <span>{{ auth()->user()->name }}</span>
    </button>

    <!-- DROPDOWN -->
    <div id="dropdownMenu" 
        class="hidden absolute right-0 mt-2 w-40 bg-white rounded-xl shadow-lg border">

        <div class="p-3 text-gray-700 border-b">
            {{ auth()->user()->email }}
        </div>

        <form method="POST" action="{{ route('auth.logout') }}">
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

    // 🔥 klik luar = nutup
    window.addEventListener('click', function(e) {
        const button = e.target.closest('button');
        const dropdown = document.getElementById('dropdownMenu');

        if (!e.target.closest('#dropdownMenu') && !button) {
            dropdown.classList.add('hidden');
        }
    });
</script>
</body>
</html>