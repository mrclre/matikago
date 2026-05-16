@extends('layouts.guru')

@section('title', 'Kelola Shop')

@section('content')

<div class="p-6">

    <!-- Judul -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            🛒
        </h1>

        <a href="#" class="bg-blue-500 text-white px-5 py-2 rounded-xl shadow hover:bg-blue-600 transition">
            + Tambah Item
        </a>
    </div>

    <!-- Statistik -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        <div class="bg-white p-6 rounded-2xl shadow">
            <h2 class="text-gray-500">Total Item</h2>
            <p class="text-3xl font-bold text-blue-500">15</p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow">
            <h2 class="text-gray-500">Item Aktif</h2>
            <p class="text-3xl font-bold text-green-500">12</p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow">
            <h2 class="text-gray-500">Item Nonaktif</h2>
            <p class="text-3xl font-bold text-red-500">3</p>
        </div>

    </div>

    <!-- Tabel Shop -->
    <div class="bg-white rounded-2xl shadow p-6">

        <h2 class="text-xl font-semibold mb-4 text-gray-700">
            🧾 Daftar Item Shop
        </h2>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">

                <thead>
                    <tr class="bg-gray-100 text-gray-600">
                        <th class="p-3">Item</th>
                        <th class="p-3">Deskripsi</th>
                        <th class="p-3">Harga (Koin)</th>
                        <th class="p-3">Efek</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($items ?? [] as $item)
                    <tr class="border-b hover:bg-gray-50">

                        <td class="p-3 font-medium">
                            {{ $item->nama }}
                        </td>

                        <td class="p-3">
                            {{ $item->deskripsi }}
                        </td>

                        <td class="p-3">
                            🪙 {{ $item->harga }}
                        </td>

                        <td class="p-3">
                            {{ $item->efek }}
                        </td>

                        <td class="p-3">
                            @if($item->status == 'aktif')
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

                    @if(empty($items))
                    <tr>
                        <td colspan="6" class="text-center p-4 text-gray-500">
                            Belum ada item di shop
                        </td>
                    </tr>
                    @endif

                </tbody>

            </table>
        </div>

    </div>

</div>

@endsection