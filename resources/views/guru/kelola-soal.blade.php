@extends('layouts.guru')

@section('title', 'Kelola Soal')

@section('content')

<div class="p-6">

    <!-- Judul -->
    <div class="flex justify-between items-center mb-6">
        <a href="#" class="bg-blue-500 text-white px-5 py-2 rounded-xl shadow hover:bg-blue-600 transition">
            + Tambah Soal
        </a>
    </div>

    <!-- Statistik -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        <div class="bg-white p-6 rounded-2xl shadow">
            <h2 class="text-gray-500">Total Soal</h2>
            <p class="text-3xl font-bold text-blue-500">50</p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow">
            <h2 class="text-gray-500">Pilihan Ganda</h2>
            <p class="text-3xl font-bold text-green-500">40</p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow">
            <h2 class="text-gray-500">Essay</h2>
            <p class="text-3xl font-bold text-yellow-500">10</p>
        </div>

    </div>

    <!-- Tabel Soal -->
    <div class="bg-white rounded-2xl shadow p-6">

        <h2 class="text-xl font-semibold mb-4 text-gray-700">
            📋 Daftar Soal
        </h2>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">

                <thead>
                    <tr class="bg-gray-100 text-gray-600">
                        <th class="p-3">Pertanyaan</th>
                        <th class="p-3">Materi</th>
                        <th class="p-3">Level</th>
                        <th class="p-3">Tipe</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($questions ?? [] as $soal)
                    <tr class="border-b hover:bg-gray-50">

                        <td class="p-3">
                            {{ Str::limit($soal->pertanyaan, 50) }}
                        </td>

                        <td class="p-3">
                            {{ $soal->materi->judul ?? '-' }}
                        </td>

                        <td class="p-3">
                            🎮 Lv. {{ $soal->level }}
                        </td>

                        <td class="p-3">
                            @if($soal->tipe == 'pg')
                                <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-sm">
                                    PG
                                </span>
                            @else
                                <span class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full text-sm">
                                    Essay
                                </span>
                            @endif
                        </td>

                        <td class="p-3 space-x-2">
                            <a href="#" class="text-blue-500 hover:underline">
                                Edit
                            </a>
                            <a href="#" class="text-red-500 hover:underline">
                                Hapus
                            </a>
                        </td>

                    </tr>
                    @endforeach

                    @if(empty($questions))
                    <tr>
                        <td colspan="5" class="text-center p-4 text-gray-500">
                            Belum ada soal
                        </td>
                    </tr>
                    @endif

                </tbody>

            </table>
        </div>

    </div>

</div>

@endsection