@extends('layouts.guru')

@section('title', 'Kelola Quest')

@section('content')

<div class="p-6">

    <!-- Judul -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            🎯 Kelola Quest
        </h1>

        <a href="#" class="bg-blue-500 text-white px-5 py-2 rounded-xl shadow hover:bg-blue-600 transition">
            + Tambah Quest
        </a>
    </div>

    <!-- Statistik -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        <div class="bg-white p-6 rounded-2xl shadow">
            <h2 class="text-gray-500">Total Quest</h2>
            <p class="text-3xl font-bold text-blue-500">20</p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow">
            <h2 class="text-gray-500">Quest Aktif</h2>
            <p class="text-3xl font-bold text-green-500">15</p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow">
            <h2 class="text-gray-500">Quest Selesai</h2>
            <p class="text-3xl font-bold text-gray-500">5</p>
        </div>

    </div>

    <!-- Tabel Quest -->
    <div class="bg-white rounded-2xl shadow p-6">

        <h2 class="text-xl font-semibold mb-4 text-gray-700">
            🗺️ Daftar Quest
        </h2>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">

                <thead>
                    <tr class="bg-gray-100 text-gray-600">
                        <th class="p-3">Nama Quest</th>
                        <th class="p-3">Deskripsi</th>
                        <th class="p-3">Tipe</th>
                        <th class="p-3">Target</th>
                        <th class="p-3">Reward</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($quests ?? [] as $quest)
                    <tr class="border-b hover:bg-gray-50">

                        <td class="p-3 font-medium">
                            {{ $quest->nama }}
                        </td>

                        <td class="p-3">
                            {{ $quest->deskripsi }}
                        </td>

                        <td class="p-3">
                            @if($quest->tipe == 'soal')
                                <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full text-sm">
                                    Soal
                                </span>
                            @elseif($quest->tipe == 'materi')
                                <span class="bg-purple-100 text-purple-600 px-3 py-1 rounded-full text-sm">
                                    Materi
                                </span>
                            @else
                                <span class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full text-sm">
                                    Lainnya
                                </span>
                            @endif
                        </td>

                        <td class="p-3">
                            {{ $quest->target }}
                        </td>

                        <td class="p-3">
                            🎁 {{ $quest->reward }} XP / Koin
                        </td>

                        <td class="p-3">
                            @if($quest->status == 'aktif')
                                <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-sm">
                                    Aktif
                                </span>
                            @else
                                <span class="bg-gray-200 text-gray-600 px-3 py-1 rounded-full text-sm">
                                    Nonaktif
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

                    @if(empty($quests))
                    <tr>
                        <td colspan="7" class="text-center p-4 text-gray-500">
                            Belum ada quest
                        </td>
                    </tr>
                    @endif

                </tbody>

            </table>
        </div>

    </div>

</div>

@endsection