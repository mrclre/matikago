@extends('layouts.admin')

@section('title', 'Kelola Pizza Level - ' . $level->nama_level)

@section('content')

<div class="p-6 bg-gray-50 min-h-screen">

    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <a href="/admin/game" class="text-sm text-indigo-600 hover:underline mb-2 inline-block">
                ← Kembali ke Kelola Game
            </a>
            <h1 class="text-3xl font-bold text-gray-800">🍕 {{ $level->nama_level }}</h1>
            <p class="text-sm text-gray-500">Kelola soal-soal dalam level ini</p>
        </div>
        <button onclick="openSoalModal()"
            class="bg-gradient-to-r from-orange-400 to-red-400 text-white px-5 py-2 rounded-xl shadow-md hover:shadow-lg hover:scale-105 transition">
            + Tambah Soal
        </button>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-6 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Info Level -->
    <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
        <div class="grid grid-cols-3 gap-4">
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Nama Level</p>
                <p class="text-lg font-bold text-gray-800">{{ $level->nama_level }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Nyawa</p>
                <p class="text-lg font-bold text-red-600">❤️ {{ $level->lives }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">XP Reward</p>
                <p class="text-lg font-bold text-indigo-600">⭐ {{ $level->xp_reward }} XP</p>
            </div>
        </div>

        <!-- Form Edit Level Info -->
        <form action="/admin/game/update/{{ $level->id }}" method="POST" class="mt-4 border-t pt-4">
            @csrf @method('PUT')
            <div class="grid grid-cols-3 gap-3">
                <input type="text" name="nama_level" value="{{ $level->nama_level }}" 
                    class="border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-orange-400 outline-none"
                    placeholder="Nama Level">
                <input type="number" name="lives" value="{{ $level->lives }}" 
                    class="border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-orange-400 outline-none"
                    placeholder="Nyawa">
                <input type="number" name="xp_reward" value="{{ $level->xp_reward }}" 
                    class="border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-orange-400 outline-none"
                    placeholder="XP Reward">
            </div>
            <div class="flex justify-end mt-3">
                <button type="submit" 
                    class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition text-sm">
                    💾 Update Info Level
                </button>
            </div>
        </form>
    </div>

    <!-- Daftar Soal -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="p-4 bg-gradient-to-r from-orange-100 to-red-100 border-b">
            <h2 class="font-bold text-gray-800">📝 Daftar Soal ({{ $level->soals->count() }})</h2>
        </div>

        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-100 text-gray-600 uppercase text-xs tracking-wider">
                    <th class="p-4 text-left">No</th>
                    <th class="p-4 text-left">Tipe Soal</th>
                    <th class="p-4 text-left">Deskripsi</th>
                    <th class="p-4 text-left">Pecahan</th>
                    <th class="p-4 text-left">Jawaban</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($level->soals->sortBy('urutan') as $soal)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-4 font-bold text-orange-600">{{ $soal->urutan }}</td>
                    <td class="p-4">
                        @if($soal->tipe_soal === 'sederhanakan')
                            <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-xs font-semibold">
                                ✏️ Sederhanakan
                            </span>
                        @else
                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-semibold">
                                🍕 Potong Pizza
                            </span>
                        @endif
                    </td>
                    <td class="p-4 text-gray-700">{{ $soal->deskripsi }}</td>
                    <td class="p-4">
                        <span class="font-mono bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs">
                            {{ $soal->pembilang }}/{{ $soal->penyebut }}
                        </span>
                        <span class="text-gray-400 text-xs ml-1">dari {{ $soal->total_potongan }} potongan</span>
                    </td>
                    <td class="p-4">
                        @if($soal->tipe_soal === 'sederhanakan')
                            <span class="font-mono bg-green-100 text-green-800 px-2 py-1 rounded text-xs font-bold">
                                {{ $soal->jawaban_pembilang }}/{{ $soal->jawaban_penyebut }}
                            </span>
                        @else
                            <span class="font-mono bg-green-100 text-green-800 px-2 py-1 rounded text-xs font-bold">
                                {{ $soal->jawaban_benar }} potongan
                            </span>
                        @endif
                    </td>
                    <td class="p-4 text-center">
                        <form action="/admin/pizza-soal/delete/{{ $soal->id }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('Hapus soal ini?')"
                                class="bg-red-100 text-red-600 px-3 py-1 rounded-lg hover:bg-red-200 transition text-xs">
                                🗑️ Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-8 text-center text-gray-400">
                        <div class="text-4xl mb-2">🍕</div>
                        <p>Belum ada soal. Klik <strong>"+ Tambah Soal"</strong> untuk mulai.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ===== MODAL TAMBAH SOAL ===== --}}
<div id="soalModal" class="fixed inset-0 bg-black/40 backdrop-blur-sm hidden items-center justify-center z-50">
    <div class="bg-white p-6 rounded-2xl w-[560px] shadow-2xl max-h-[90vh] overflow-y-auto">
        <h2 class="text-xl font-bold mb-4 text-gray-800">🍕 Tambah Soal Pizza</h2>
        <!-- ✅ BENAR -->
        <form action="/admin/pizza-levels/{{ $level->id }}/soal/store" method="POST" class="space-y-4">
            @csrf

            {{-- Tipe Soal --}}
            <div>
                <label class="text-sm font-semibold text-gray-700 mb-2 block">📋 Tipe Soal</label>
                <div class="flex gap-4">
                    <label class="flex items-center gap-2 cursor-pointer bg-blue-50 px-4 py-3 rounded-lg border-2 border-blue-200 hover:border-blue-400 transition">
                        <input type="radio" name="tipe_soal" value="potong" checked
                            class="w-4 h-4 text-blue-600" onchange="toggleSoalType(this.value)">
                        <div>
                            <div class="text-sm font-bold text-blue-700">🍕 Potong Pizza</div>
                            <div class="text-xs text-gray-500">Drag & drop potongan</div>
                        </div>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer bg-purple-50 px-4 py-3 rounded-lg border-2 border-purple-200 hover:border-purple-400 transition">
                        <input type="radio" name="tipe_soal" value="sederhanakan"
                            class="w-4 h-4 text-purple-600" onchange="toggleSoalType(this.value)">
                        <div>
                            <div class="text-sm font-bold text-purple-700">✏️ Sederhanakan</div>
                            <div class="text-xs text-gray-500">Input pecahan sederhana</div>
                        </div>
                    </label>
                </div>
            </div>

            <hr class="border-gray-200">

            {{-- Deskripsi --}}
            <div>
                <label class="text-xs text-gray-500 mb-1 block">Deskripsi Soal</label>
                <textarea name="deskripsi" rows="2" required
                    placeholder="Contoh: Berapa potongan pizza yang harus kamu ambil?" id="soal_deskripsi"
                    class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-orange-400 outline-none"></textarea>
                <p class="text-xs text-gray-400 mt-1" id="hint_deskripsi">
                    💡 Untuk mode potong: "Berapa potongan pizza untuk 3/4?"<br>
                    💡 Untuk mode sederhanakan: "Sederhanakan pecahan 6/12"
                </p>
            </div>

            {{-- Pecahan --}}
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="text-xs text-gray-500 mb-1 block">Pembilang</label>
                    <input type="number" name="pembilang" min="1" required placeholder="3"
                        class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-orange-400 outline-none">
                </div>
                <div>
                    <label class="text-xs text-gray-500 mb-1 block">Penyebut</label>
                    <input type="number" name="penyebut" min="1" required placeholder="4"
                        class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-orange-400 outline-none">
                </div>
                <div id="wrapper_total_potongan">
                    <label class="text-xs text-gray-500 mb-1 block">Total Potongan Pizza</label>
                    <input type="number" name="total_potongan" min="1" required placeholder="8"
                        class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-orange-400 outline-none">
                    <p class="text-xs text-gray-400 mt-1">Harus kelipatan penyebut</p>
                </div>
            </div>

            {{-- Info Jawaban --}}
            <div class="bg-green-50 border border-green-200 rounded-lg p-3">
                <p class="text-xs font-semibold text-green-700 mb-1">ℹ️ Info Perhitungan Otomatis</p>
                <p class="text-xs text-gray-600" id="info_jawaban">
                    Sistem akan otomatis menghitung jawaban berdasarkan tipe soal yang dipilih.
                </p>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeSoalModal()"
                    class="bg-gray-200 px-4 py-2 rounded-lg hover:bg-gray-300 transition">Batal</button>
                <button type="submit"
                    class="bg-gradient-to-r from-orange-400 to-red-400 text-white px-4 py-2 rounded-lg hover:scale-105 transition">
                    💾 Simpan Soal
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openSoalModal() {
    const modal = document.getElementById('soalModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    toggleSoalType('potong'); // default
}

function closeSoalModal() {
    const modal = document.getElementById('soalModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function toggleSoalType(type) {
    const deskripsi    = document.getElementById('soal_deskripsi');
    const hintDeskripsi = document.getElementById('hint_deskripsi');
    const infoJawaban  = document.getElementById('info_jawaban');
    const wrapperTotal = document.getElementById('wrapper_total_potongan');
    const inputTotal   = wrapperTotal.querySelector('input[name="total_potongan"]'); // ← tambah ini

    if (type === 'sederhanakan') {
        deskripsi.placeholder = 'Sederhanakan pecahan berikut!';
        hintDeskripsi.innerHTML = '💡 Contoh: "Sederhanakan pecahan 6/12 menjadi bentuk paling sederhana"';
        infoJawaban.innerHTML = 
            '<strong>Mode Sederhanakan:</strong><br>' +
            'Sistem akan menghitung FPB (Faktor Persekutuan Terbesar) dari pembilang dan penyebut, ' +
            'lalu membagi keduanya untuk mendapat bentuk sederhana.<br>' +
            'Misal: 6/12 → FPB(6,12) = 6 → Jawaban: 1/2';
        wrapperTotal.style.display = 'none';
        inputTotal.removeAttribute('required'); // ← kunci fix!
        inputTotal.value = '';                  // ← bersihkan valuenya
    } else {
        deskripsi.placeholder = 'Berapa potongan pizza yang harus kamu ambil?';
        hintDeskripsi.innerHTML = '💡 Contoh: "Ambil 3/4 bagian dari pizza yang terbagi 8 potong"';
        infoJawaban.innerHTML = 
            '<strong>Mode Potong Pizza:</strong><br>' +
            'Sistem akan menghitung jumlah potongan yang harus diambil dengan rumus:<br>' +
            '<code>(total_potongan / penyebut) × pembilang</code><br>' +
            'Misal: 3/4 dari 8 potong → (8/4)×3 = 6 potongan';
        wrapperTotal.style.display = 'block';
        inputTotal.setAttribute('required', 'required'); // ← kembalikan required
    }
}
</script>

@endsection