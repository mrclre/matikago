@extends('layouts.admin')

@section('content')
<div class="p-6 bg-gray-50 min-h-screen">

    <!-- HEADER -->
    <div class="mb-6">
        <a href="/admin/game" class="text-indigo-500 text-sm hover:underline">← Kembali ke Kelola Game</a>
        <h1 class="text-3xl font-bold text-gray-800 mt-2">
            🧺 Edit Level: <span class="text-indigo-600">{{ $level->nama_level }}</span>
        </h1>
        <p class="text-gray-500 text-sm">Game: {{ $game->name }}</p>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-6 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-6 shadow-sm">
            <ul class="list-disc list-inside text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- INFO & UPDATE LEVEL --}}
    <div class="bg-white p-6 rounded-2xl shadow-md mb-8">
        <h2 class="font-semibold text-lg mb-4 text-gray-700">✏️ Update Level</h2>
        <form method="POST" action="/admin/level/update/{{ $level->id }}" class="grid grid-cols-2 gap-4">
            @csrf
            @method('PUT')

            <div class="col-span-2">
                <label class="text-xs text-gray-500 mb-1 block">Nama Level</label>
                <input type="text" name="nama_level" value="{{ old('nama_level', $level->nama_level) }}"
                    class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 outline-none">
            </div>

            <div class="col-span-2">
                <label class="text-xs text-gray-500 mb-1 block">Sub Materi</label>
                <select name="sub_materi_id"
                    class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 outline-none">
                    <option value="">Pilih Sub Materi</option>
                    @foreach($materials as $m)
                        <option value="{{ $m->id }}" {{ old('sub_materi_id', $level->sub_materi_id) == $m->id ? 'selected' : '' }}>
                            {{ $m->judul }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-span-2">
                <label class="text-xs text-gray-500 mb-1 block">Deskripsi Soal (Opsional)</label>
                <textarea name="deskripsi" rows="2" placeholder="Contoh: Tangkap bilangan 'seribu delapan ratus'"
                    class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 outline-none">{{ old('deskripsi', $level->deskripsi) }}</textarea>
                <p class="text-xs text-gray-400 mt-1">💡 Deskripsi akan ditampilkan sebagai soal di game</p>
            </div>

            <div class="col-span-2">
                <label class="text-xs text-gray-500 mb-1 block">Tipe Item</label>
                <div class="flex gap-4">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="tipe_item" value="emoji"
                            {{ old('tipe_item', $level->tipe_item ?? 'emoji') == 'emoji' ? 'checked' : '' }}
                            onchange="toggleItemType('emoji')"
                            class="w-4 h-4 text-indigo-600">
                        <span class="text-sm text-gray-700">🍎 Emoji</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="tipe_item" value="angka"
                            {{ old('tipe_item', $level->tipe_item ?? '') == 'angka' ? 'checked' : '' }}
                            onchange="toggleItemType('angka')"
                            class="w-4 h-4 text-indigo-600">
                        <span class="text-sm text-gray-700">🔢 Angka</span>
                    </label>
                </div>
            </div>

            <div>
                <label class="text-xs text-gray-500 mb-1 block">Target Item</label>
                <input type="text" name="target_item" value="{{ old('target_item', $level->target_item) }}" id="target_item"
                    placeholder="🍎 atau 1800"
                    class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 outline-none">
                <p class="text-xs text-gray-400 mt-1" id="hint_target">Emoji: 🍎 | Angka: 1800</p>
            </div>

            <div>
                <label class="text-xs text-gray-500 mb-1 block">Jumlah Target</label>
                <input type="number" name="target_jumlah" value="{{ old('target_jumlah', $level->target_jumlah) }}"
                    class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 outline-none">
            </div>

            <div>
                <label class="text-xs text-gray-500 mb-1 block">Nyawa</label>
                <input type="number" name="lives" value="{{ old('lives', $level->lives) }}"
                    class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 outline-none">
            </div>

            <div>
                <label class="text-xs text-gray-500 mb-1 block">Speed</label>
                <input type="number" name="speed" step="0.1" value="{{ old('speed', $level->speed) }}"
                    class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 outline-none">
            </div>

            <div>
                <label class="text-xs text-gray-500 mb-1 block">XP Reward</label>
                <input type="number" name="xp_reward" value="{{ old('xp_reward', $level->xp_reward ?? 10) }}"
                    class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 outline-none">
            </div>

            <div class="col-span-2">
                <label class="text-xs text-gray-500 mb-1 block">Items yang Jatuh (pisah koma)</label>
                <input type="text" name="items" value="{{ old('items', implode(',', $level->items ?? [])) }}" id="items_input"
                    placeholder="🍎,🍌,🍇 atau 100,200,300,400"
                    class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 outline-none">
                <p class="text-xs text-gray-400 mt-1" id="hint_items">
                    Emoji: 🍎,🍌,🍇 | Angka: 100,200,1800,500
                </p>
            </div>

            <div class="col-span-2 text-right">
                <button class="bg-gradient-to-r from-indigo-500 to-purple-500 text-white px-5 py-2 rounded-xl hover:scale-105 transition shadow-md">
                    Update Level
                </button>
            </div>
        </form>
    </div>

    {{-- PREVIEW LEVEL --}}
    <div class="bg-white p-6 rounded-2xl shadow-md">
        <h2 class="font-semibold text-lg mb-4 text-gray-700">📋 Detail Level</h2>

        @if($level->deskripsi)
        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-4 rounded-r-lg">
            <p class="text-xs text-blue-600 font-semibold mb-1">📝 SOAL:</p>
            <p class="text-sm text-gray-800">{{ $level->deskripsi }}</p>
        </div>
        @endif

        <div class="grid grid-cols-2 gap-4">
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-xs text-gray-500 mb-1">Level Number</p>
                <p class="text-lg font-bold text-indigo-600">{{ $level->level_order }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-xs text-gray-500 mb-1">Nama Level</p>
                <p class="text-lg font-bold text-gray-800">{{ $level->nama_level }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-xs text-gray-500 mb-1">Tipe Item</p>
                <p class="text-lg font-bold text-gray-800">
                    @if(($level->tipe_item ?? 'emoji') == 'emoji')
                        🍎 Emoji
                    @else
                        🔢 Angka
                    @endif
                </p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-xs text-gray-500 mb-1">Target</p>
                <p class="text-lg font-bold text-gray-800">{{ $level->target_item }} x {{ $level->target_jumlah }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg col-span-2">
                <p class="text-xs text-gray-500 mb-1">Items yang Jatuh</p>
                <div class="flex gap-2 flex-wrap mt-1">
                    @foreach($level->items ?? [] as $item)
                        <span class="bg-indigo-100 text-indigo-600 px-3 py-1 rounded-full text-sm font-semibold">{{ $item }}</span>
                    @endforeach
                </div>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-xs text-gray-500 mb-1">Nyawa</p>
                <p class="text-lg font-bold text-red-500">❤️ {{ $level->lives }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-xs text-gray-500 mb-1">Speed</p>
                <p class="text-lg font-bold text-gray-800">{{ $level->speed }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-xs text-gray-500 mb-1">XP Reward</p>
                <p class="text-lg font-bold text-yellow-500">⭐ {{ $level->xp_reward ?? 10 }}</p>
            </div>
        </div>
    </div>

</div>

<script>
function toggleItemType(type) {
    const hintTarget = document.getElementById('hint_target');
    const hintItems  = document.getElementById('hint_items');
    const targetInput = document.getElementById('target_item');
    const itemsInput  = document.getElementById('items_input');

    if (type === 'angka') {
        hintTarget.textContent   = 'Contoh: 1800, 250, 500';
        hintItems.textContent    = 'Contoh angka: 100,200,1800,500,1000';
        targetInput.placeholder  = '1800';
        itemsInput.placeholder   = '100,200,1800,500,1000';
    } else {
        hintTarget.textContent   = 'Contoh: 🍎, 🍌, 🍇';
        hintItems.textContent    = 'Contoh emoji: 🍎,🍌,🍇,🍊,🍓';
        targetInput.placeholder  = '🍎';
        itemsInput.placeholder   = '🍎,🍌,🍇,🍊,🍓';
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const selectedType = document.querySelector('input[name="tipe_item"]:checked').value;
    toggleItemType(selectedType);
});
</script>

@endsection