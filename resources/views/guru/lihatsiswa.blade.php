@extends('layouts.guru')

@section('title', 'Siswa')

@section('content')

<div class="p-6">
    <!-- Statistik Ringkas -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        <div class="bg-white p-6 rounded-2xl shadow">
            <h2 class="text-gray-500">Total Siswa</h2>
            <p class="text-3xl font-bold text-blue-500">30</p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow">
            <h2 class="text-gray-500">Rata-rata Level</h2>
            <p class="text-3xl font-bold text-green-500">Level 5</p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow">
            <h2 class="text-gray-500">Misi Selesai</h2>
            <p class="text-3xl font-bold text-yellow-500">120</p>
        </div>

    </div>

    <!-- Tabel Progress Siswa -->
    <div class="bg-white rounded-2xl shadow p-6">

        <h2 class="text-xl font-semibold mb-4 text-gray-700">
            📊 Daftar Siswa
        </h2>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">

                <thead>
                    <tr class="bg-gray-100 text-gray-600">
                        <th class="p-3">Nama</th>
                        <th class="p-3">Level</th>
                        <th class="p-3">XP</th>
                        <th class="p-3">Progress</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <!-- Contoh Data -->
                    @foreach ($students ?? [] as $student)
                    <tr class="border-b hover:bg-gray-50">

                        <td class="p-3 font-medium">
                            {{ $student->name }}
                        </td>

                        <td class="p-3">
                            🎮 Lv. {{ $student->level }}
                        </td>

                        <td class="p-3">
                            {{ $student->xp }} XP
                        </td>

                        <td class="p-3 w-1/3">
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div class="bg-blue-500 h-3 rounded-full"
                                     style="width: {{ $student->progress }}%">
                                </div>
                            </div>
                            <span class="text-sm text-gray-500">
                                {{ $student->progress }}%
                            </span>
                        </td>

                        <td class="p-3">
                            <a href="#" class="text-blue-500 hover:underline">
                                Detail
                            </a>
                        </td>

                    </tr>
                    @endforeach

                    <!-- Kalau belum ada data -->
                    @if(empty($students))
                    <tr>
                        <td colspan="5" class="text-center p-4 text-gray-500">
                            Belum ada data siswa
                        </td>
                    </tr>
                    @endif

                </tbody>

            </table>
        </div>

    </div>

</div>

@endsection