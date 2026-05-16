@extends('layouts.guru')

@section('title', 'Dashboard Guru')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('chartNilai').getContext('2d');

    const chartNilai = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Andi', 'Budi', 'Citra', 'Dina', 'Eka'],
            datasets: [{
                label: 'Nilai',
                data: [80, 75, 90, 85, 70],
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100
                }
            }
        }
    });
</script>

<!-- Chart Nilai Siswa -->
<div class="bg-white p-6 rounded-2xl shadow mb-8">
    <h2 class="text-xl font-semibold mb-4 text-gray-700">
        📊 Grafik Nilai Siswa
    </h2>
    <canvas id="chartNilai" height="100"></canvas>
</div>

<!-- 📊 STAT CARD -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

  <div class="bg-white p-4 rounded-xl shadow">
    👨‍🎓 <p class="font-semibold">Total Siswa</p>
    <p class="text-2xl font-bold">120</p>
  </div>

  <div class="bg-white p-4 rounded-xl shadow">
    📚 <p class="font-semibold">Materi</p>
    <p class="text-2xl font-bold">15</p>
  </div>

  <div class="bg-white p-4 rounded-xl shadow">
    🎯 <p class="font-semibold">Challenge</p>
    <p class="text-2xl font-bold">8</p>
  </div>

</div>

<!-- 📈 PROGRESS -->
<div class="bg-white p-6 rounded-xl shadow">
  <h2 class="text-lg font-bold mb-4">Progress Siswa</h2>

  <p class="text-gray-500">Nanti isi chart / data di sini</p>
</div>

@endsection