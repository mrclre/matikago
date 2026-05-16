@extends('layouts.guru')

@section('title', 'Kelola Event')

@section('content')

<div class="p-6">

    <!-- Judul -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            🎉 Kelola Event
        </h1>

        <a href="#" class="bg-blue-500 text-white px-5 py-2 rounded-xl shadow hover:bg-blue-600 transition">
            + Tambah Event
        </a>
    </div>

    <!-- Statistik -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        <div class="bg-white p-6 rounded-2xl shadow">
            <h2 class="text-gray-500">Total Event</h2>
            <p class="text-3xl font-bold text-blue-500">8</p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow">
            <h2 class="text-gray-500">Event Aktif</h2>
            <p class="text-3xl font-bold text-green-500">3</p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow">
            <h2 class="text-gray-500">Event Selesai</h2>
            <p class="text-3xl font-bold text-gray-500">5</p>
        </div>

    </div>

    <!-- Tabel Event -->
    <div class="bg-white rounded-2xl shadow p-6">

        <h2 class="text-xl font-semibold mb-4 text-gray-700">
            📅 Daftar Event
        </h2>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">

                <thead>
                    <tr class="bg-gray-100 text-gray-600">
                        <th class="p-3">Nama Event</th>
                        <th class="p-3">Deskripsi</th>
                        <th class="p-3">Tanggal Mulai</th>
                        <th class="p-3">Tanggal Selesai</th>
                        <th class="p-3">Reward</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($events ?? [] as $event)
                    <tr class="border-b hover:bg-gray-50">

                        <td class="p-3 font-medium">
                            {{ $event->nama }}
                        </td>

                        <td class="p-3">
                            {{ $event->deskripsi }}
                        </td>

                        <td class="p-3">
                            {{ $event->tanggal_mulai }}
                        </td>

                        <td class="p-3">
                            {{ $event->tanggal_selesai }}
                        </td>

                        <td class="p-3">
                            🎁 {{ $event->reward }}
                        </td>

                        <td class="p-3">
                            @if(now()->between($event->tanggal_mulai, $event->tanggal_selesai))
                                <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-sm">
                                    Aktif
                                </span>
                            @elseif(now()->lt($event->tanggal_mulai))
                                <span class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full text-sm">
                                    Akan Datang
                                </span>
                            @else
                                <span class="bg-gray-200 text-gray-600 px-3 py-1 rounded-full text-sm">
                                    Selesai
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

                    @if(empty($events))
                    <tr>
                        <td colspan="7" class="text-center p-4 text-gray-500">
                            Belum ada event
                        </td>
                    </tr>
                    @endif

                </tbody>

            </table>
        </div>

    </div>

</div>

@endsection