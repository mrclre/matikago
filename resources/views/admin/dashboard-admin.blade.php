@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<!-- 🏠 DASHBOARD ADMIN EDUKASI -->
<div class="space-y-6">
  
  <!-- 🎯 HEADER -->
  <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
      <h1 class="text-3xl font-bold text-gray-900">Dashboard Admin</h1>
      <p class="text-gray-500 mt-1">Kelola platform edukasi MatikaGo</p>
    </div>
    <div class="flex gap-3">
      <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
        📊 Laporan Lengkap
      </button>
      <button class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
        ➕ Tambah Konten
      </button>
    </div>
  </div>

  <!-- 📈 STATISTICS CARDS -->
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    
    <!-- Total Siswa -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-all">
      <div class="flex items-center">
        <div class="p-3 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl text-white">
          <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
            <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3z"/>
          </svg>
        </div>
        <div class="ml-4">
          <p class="text-sm font-medium text-gray-500">Total Siswa</p>
          <p class="text-3xl font-bold text-gray-900" id="total-siswa">{{ $stats['siswa'] ?? 0 }}</p>
        </div>
      </div>
    </div>

    <!-- Total Guru -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-all">
      <div class="flex items-center">
        <div class="p-3 bg-gradient-to-r from-green-500 to-green-600 rounded-xl text-white">
          <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z"/>
          </svg>
        </div>
        <div class="ml-4">
          <p class="text-sm font-medium text-gray-500">Total Guru</p>
          <p class="text-3xl font-bold text-gray-900" id="total-guru">{{ $stats['guru'] ?? 0 }}</p>
        </div>
      </div>
    </div>

    <!-- Total Materi -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-all">
      <div class="flex items-center">
        <div class="p-3 bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl text-white">
          <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
        </div>
        <div class="ml-4">
          <p class="text-sm font-medium text-gray-500">Total Materi</p>
          <p class="text-3xl font-bold text-gray-900" id="total-materi">{{ $stats['materi'] ?? 0 }}</p>
        </div>
      </div>
    </div>

    <!-- Total XP Dibagikan -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-all">
      <div class="flex items-center">
        <div class="p-3 bg-gradient-to-r from-orange-500 to-orange-600 rounded-xl text-white">
          <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
            <path d="M11 3a1 1 0 10-2 0v1a1 1 0 102 0V3zM15.657 5.757a1 1 0 00-1.414-1.414l-.707.707a1 1 0 001.414 1.414l.707-.707zM18 10a1 1 0 01-1 1h-1a1 1 0 110-2h1a1 1 0 011 1zM5.05 6.464A1 1 0 106.464 5.05l-.707-.707a1 1 0 00-1.414 1.414l.707.707zM5 10a1 1 0 01-1 1H3a1 1 0 110-2h1a1 1 0 011 1zM8 9v1a1 1 0 102 0V9a1 1 0 10-2 0z"/>
          </svg>
        </div>
        <div class="ml-4">
          <p class="text-sm font-medium text-gray-500">Total XP</p>
          <p class="text-3xl font-bold text-gray-900" id="total-xp">{{ number_format($stats['xp'] ?? 0) }}</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Total Siswa Aktif -->
  <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-all">
      <div class="flex items-center">
          <div class="p-3 bg-gradient-to-r from-indigo-500 to-indigo-600 rounded-xl text-white">
              <svg class="w-6 h-6" fill="currentColor">
                  <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
              </svg>
          </div>
          <div class="ml-4">
              <p class="text-sm font-medium text-gray-500">Siswa Aktif</p>
              <p class="text-3xl font-bold text-gray-900">{{ $stats['siswa_aktif'] ?? 0 }}</p>
          </div>
      </div>
  </div>

  <!-- charttt -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- 📈 CHART (2 KOLOM) -->
    <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold">📈 Siswa Baru Minggu Ini</h3>
            <select id="chartRange" class="border p-2 rounded text-sm">
                <option value="7">7 Hari</option>
                <option value="30">30 Hari</option>
                <option value="90">90 Hari</option>
            </select>
        </div>

        <!-- KHUSUS AREA CHART -->
        <div class="h-[260px]">
            <canvas id="siswaChart" class="w-full h-full"></canvas>
        </div>
    </div>

    <!-- 🔔 AKTIVITAS (1 KOLOM) -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <h3 class="text-lg font-semibold mb-4">🔔 Aktivitas Terbaru</h3>

        <div class="space-y-3 h-[260px] overflow-y-auto">
            <div class="flex items-center p-3 bg-blue-50 rounded-lg">
                <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                <span class="ml-3 text-sm">Siswa baru bergabung: <strong>Budi</strong></span>
                <span class="ml-auto text-xs text-gray-500">2 menit</span>
            </div>
            <!-- dll -->
        </div>
    </div>

</div>
    <!-- 🔔 Recent Activity -->
    <!-- <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
      <h3 class="text-lg font-semibold mb-4">🔔 Aktivitas Terbaru</h3>
      <div class="space-y-3 max-h-96 overflow-y-auto">
        <div class="flex items-center p-3 bg-blue-50 rounded-lg">
          <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
          <span class="ml-3 text-sm">Siswa baru bergabung: <strong>Budi</strong></span>
          <span class="ml-auto text-xs text-gray-500">2 menit</span>
        </div>
        <div class="flex items-center p-3 bg-green-50 rounded-lg">
          <div class="w-2 h-2 bg-green-500 rounded-full"></div>
          <span class="ml-3 text-sm">Materi baru ditambah: <strong>Aljabar</strong></span>
          <span class="ml-auto text-xs text-gray-500">1 jam</span>
        </div>
        <div class="flex items-center p-3 bg-orange-50 rounded-lg">
          <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
          <span class="ml-3 text-sm">Quest selesai: <strong>10 siswa</strong></span>
          <span class="ml-auto text-xs text-gray-500">3 jam</span>
        </div>
      </div>
    </div>
  </div> -->

  <!-- 🛠️ QUICK ACTIONS -->
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-all">
      <h4 class="font-semibold mb-3">👤 Kelola User</h4>
      <p class="text-sm text-gray-500 mb-4">Lihat & edit siswa/guru</p>
      <a href="/admin/kelola-user" class="text-blue-600 hover:text-blue-800 font-medium">Kelola →</a>
    </div>
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-all">
      <h4 class="font-semibold mb-3">📚 Materi</h4>
      <p class="text-sm text-gray-500 mb-4">Tambah/edit materi pelajaran</p>
      <a href="/admin/materi" class="text-blue-600 hover:text-blue-800 font-medium">Kelola →</a>
    </div>
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-all">
      <h4 class="font-semibold mb-3">🎮 Games</h4>
      <p class="text-sm text-gray-500 mb-4">Buat game edukasi baru</p>
      <a href="/admin/game" class="text-blue-600 hover:text-blue-800 font-medium">Kelola →</a>
    </div>
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-all">
      <h4 class="font-semibold mb-3">📊 Laporan</h4>
      <p class="text-sm text-gray-500 mb-4">Statistik lengkap platform</p>
      <a href="/admin/reports" class="text-blue-600 hover:text-blue-800 font-medium">Lihat →</a>
    </div>
  </div>

</div>

<!-- 🔔 TOAST NOTIFICATION (Opsional) -->
<div id="toast" class="fixed top-4 right-4 z-50 hidden">
  <div class="bg-green-500 text-white px-6 py-4 rounded-lg shadow-lg">
    <div class="flex items-center">
      <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
      </svg>
      <span>Selamat! Dashboard berhasil dimuat</span>
    </div>
  </div>
</div>

<script>
let siswaChartInstance = null;
let badgesChartInstance = null;

document.addEventListener('DOMContentLoaded', function () {

    // =============================
    // 🔔 TOAST (AMAN)
    // =============================
    const toast = document.getElementById('toast');
    if (toast) {
        setTimeout(() => {
            toast.classList.remove('hidden');
            setTimeout(() => toast.classList.add('hidden'), 3000);
        }, 500);
    }

    // =============================
    // 📈 CHART SISWA
    // =============================
    const siswaCanvas = document.getElementById('siswaChart');
    if (siswaCanvas) {

        const ctx = siswaCanvas.getContext('2d');

        // destroy kalau sudah ada (ANTI INFINITY)
        if (siswaChartInstance) {
            siswaChartInstance.destroy();
        }

        siswaChartInstance = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
                datasets: [{
                    label: 'Siswa Baru',
                    data: [12, 19, 15, 28, 35, 22, 45],
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#3B82F6',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top' }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 10 }
                    }
                }
            }
        });

        // =============================
        // 🔁 UPDATE RANGE (ANTI DOUBLE EVENT)
        // =============================
        const range = document.getElementById('chartRange');
        if (range) {
            range.onchange = function () {
                const days = parseInt(this.value);
                const labels = [];
                const data = [];

                for (let i = days - 1; i >= 0; i--) {
                    const date = new Date();
                    date.setDate(date.getDate() - i);
                    labels.push(date.toLocaleDateString('id-ID', { weekday: 'short' }));
                    data.push(Math.floor(Math.random() * 50));
                }

                siswaChartInstance.data.labels = labels;
                siswaChartInstance.data.datasets[0].data = data;
                siswaChartInstance.update();
            };
        }
    }

    // =============================
    // 🏅 BADGES CHART (FIX JUGA)
    // =============================
    const badgesCanvas = document.getElementById('badgesChart');
    if (badgesCanvas) {

        const badgesCtx = badgesCanvas.getContext('2d');

        if (badgesChartInstance) {
            badgesChartInstance.destroy();
        }

        badgesChartInstance = new Chart(badgesCtx, {
            type: 'doughnut',
            data: {
                labels: ['Bronze', 'Silver', 'Gold', 'Platinum'],
                datasets: [{
                    data: [300, 150, 80, 20],
                    backgroundColor: [
                        '#CD7F32', '#C0C0C0', '#FFD700', '#E5E4E2'
                    ],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }

});
</script>

@endsection