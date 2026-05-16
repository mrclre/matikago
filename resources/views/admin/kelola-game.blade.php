@extends('layouts.admin')

@section('title', 'Kelola Game')

@section('content')

<div class="p-6 bg-gray-50 min-h-screen">

    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">🎮 Kelola Game</h1>
            <p class="text-sm text-gray-500">Manajemen game pembelajaran</p>
        </div>
        <button onclick="openModal()"
            class="bg-gradient-to-r from-indigo-500 to-purple-500 text-white px-5 py-2 rounded-xl shadow-md hover:shadow-lg hover:scale-105 transition">
            + Tambah Game
        </button>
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

    <!-- Table -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-100 text-gray-600 uppercase text-xs tracking-wider">
                    <th class="p-4 text-left">No</th>
                    <th class="p-4 text-left">Nama</th>
                    <th class="p-4 text-left">Tipe</th>
                    <th class="p-4 text-left">XP</th>
                    <th class="p-4 text-center">Sub Materi</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach($games as $i => $game)

                {{-- Row utama game --}}
                <tr class="border-b bg-white hover:bg-gray-50 cursor-pointer transition"
                    onclick="toggleLevel({{ $game->id }})">
                    <td class="p-4 text-gray-700 font-medium">{{ $i+1 }}</td>
                    <td class="p-4 font-bold text-gray-800">{{ $game->name }}</td>
                    <td class="p-4">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            @if($game->type == 'quiz') bg-blue-100 text-blue-600
                            @elseif($game->type == 'dragdrop') bg-yellow-100 text-yellow-600
                            @else bg-purple-100 text-purple-600 @endif">
                            {{ $game->type }}
                        </span>
                    </td>
                    <td class="p-4 font-bold text-indigo-600">+{{ $game->xp_reward }} XP</td>
                    <td class="p-4 text-center text-gray-500 text-xs">
                        {{ $game->fruitBaskets->count() }} sub materi
                        <span id="arrow-{{ $game->id }}" class="ml-1 text-gray-400">▼</span>
                    </td>
                    <td class="p-4" onclick="event.stopPropagation()">
                        <div class="flex justify-center gap-2">
                            <button
                                data-id="{{ $game->id }}"
                                data-name="{{ $game->name }}"
                                data-type="{{ $game->type }}"
                                data-xp="{{ $game->xp_reward }}"
                                onclick="editGame(this)"
                                class="bg-blue-100 text-blue-600 px-3 py-1 rounded-lg hover:bg-blue-200 transition text-xs">
                                ✏️ Edit
                            </button>
                            <form action="/admin/game/delete/{{ $game->id }}" method="POST">
                                @csrf @method('DELETE')
                                <button onclick="return confirm('Yakin hapus game ini?')"
                                    class="bg-red-100 text-red-600 px-3 py-1 rounded-lg hover:bg-red-200 transition text-xs">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>

                {{-- Row accordion: daftar sub materi / level --}}
                <tr id="levels-{{ $game->id }}" class="hidden">
                    <td colspan="6" class="bg-indigo-50 px-10 py-4">

                        @if($game->type == 'dragdrop')
                        {{-- ===== FRUIT BASKET LEVELS ===== --}}
                        <div class="flex justify-between items-center mb-3">
                            <span class="text-xs font-bold text-indigo-700 uppercase tracking-wider">
                                🧺 Fruit Basket Levels
                            </span>
                            <button onclick="openLevelModal({{ $game->id }})"
                                class="text-xs bg-indigo-500 text-white px-3 py-1 rounded-lg hover:bg-indigo-600 transition">
                                + Tambah Level
                            </button>
                        </div>
                        <table class="w-full text-sm bg-white rounded-xl overflow-hidden shadow-sm">
                            <thead>
                                <tr class="text-gray-400 text-xs uppercase bg-gray-50">
                                    <th class="px-4 py-2 text-left">Order</th>
                                    <th class="px-4 py-2 text-left">Nama Level</th>
                                    <th class="px-4 py-2 text-left">Sub Materi</th>
                                    <th class="px-4 py-2 text-left">Tipe</th>
                                    <th class="px-4 py-2 text-left">Target</th>
                                    <th class="px-4 py-2 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($game->fruitBaskets->sortBy('level_order') as $level)
                                <tr class="border-t border-gray-100 hover:bg-gray-50">
                                    <td class="px-4 py-2 font-bold text-indigo-500">#{{ $level->level_order }}</td>
                                    <td class="px-4 py-2 text-gray-700">{{ $level->nama_level }}</td>
                                    <td class="px-4 py-2 text-gray-500 text-xs">{{ $level->subMateri->judul ?? '-' }}</td>
                                    <td class="px-4 py-2">
                                        @if(($level->tipe_item ?? 'emoji') == 'emoji')
                                            <span class="bg-green-100 text-green-600 px-2 py-1 rounded text-xs">🍎 Emoji</span>
                                        @else
                                            <span class="bg-blue-100 text-blue-600 px-2 py-1 rounded text-xs">🔢 Angka</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2 text-gray-500 text-xs">{{ $level->target_item }} x{{ $level->target_jumlah }}</td>
                                    <td class="px-4 py-2 text-center flex gap-2 justify-center">
                                        <a href="/admin/game/{{ $game->id }}/levels/{{ $level->id }}/edit"
                                            class="text-xs bg-blue-100 text-blue-600 px-2 py-1 rounded hover:bg-blue-200">✏️ Edit</a>
                                        <form action="/admin/game/levels/delete/{{ $level->id }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button onclick="return confirm('Hapus level ini?')"
                                                class="text-xs bg-red-100 text-red-500 px-2 py-1 rounded hover:bg-red-200">🗑️</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-4 text-center text-gray-400 text-xs">
                                        Belum ada level. Klik "+ Tambah Level".
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>

                        @elseif($game->type == 'puzzle')
                        {{-- ===== PIZZA LEVELS ===== --}}
                        <div class="flex justify-between items-center mb-3">
                            <span class="text-xs font-bold text-orange-600 uppercase tracking-wider">
                                🍕 Pizza Fraction Levels
                            </span>
                            <button onclick="openPizzaModal({{ $game->id }})"
                                class="text-xs bg-orange-500 text-white px-3 py-1 rounded-lg hover:bg-orange-600 transition">
                                + Tambah Level
                            </button>
                        </div>
                        <table class="w-full text-sm bg-white rounded-xl overflow-hidden shadow-sm">
                            <thead>
                                <tr class="text-gray-400 text-xs uppercase bg-gray-50">
                                    <th class="px-4 py-2 text-left">Order</th>
                                    <th class="px-4 py-2 text-left">Nama Level</th>
                                    <th class="px-4 py-2 text-left">Sub Materi</th>
                                    <th class="px-4 py-2 text-left">Soal</th>
                                    <th class="px-4 py-2 text-left">Lives</th>
                                    <th class="px-4 py-2 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($game->pizzaLevels->sortBy('level_order') as $level)
                                <tr class="border-t border-gray-100 hover:bg-gray-50">
                                    <td class="px-4 py-2 font-bold text-orange-500">#{{ $level->level_order }}</td>
                                    <td class="px-4 py-2 text-gray-700">{{ $level->nama_level }}</td>
                                    <td class="px-4 py-2 text-gray-500 text-xs">{{ $level->subMateri->judul ?? '-' }}</td>
                                    <td class="px-4 py-2 text-gray-500 text-xs">{{ $level->soals->count() }} soal</td>
                                    <td class="px-4 py-2 text-red-500 text-xs">❤️ {{ $level->lives }}</td>
                                    <td class="px-4 py-2 text-center flex gap-2 justify-center">
                                        <a href="/admin/game/{{ $game->id }}/pizza-levels/{{ $level->id }}/edit"
                                            class="text-xs bg-blue-100 text-blue-600 px-2 py-1 rounded hover:bg-blue-200">✏️ Edit Soal</a>
                                        <form action="/admin/game/pizza-levels/delete/{{ $level->id }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button onclick="return confirm('Hapus level ini?')"
                                                class="text-xs bg-red-100 text-red-500 px-2 py-1 rounded hover:bg-red-200">🗑️</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-4 text-center text-gray-400 text-xs">
                                        Belum ada level pizza. Klik "+ Tambah Level".
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                        @endif

                    </td>
                </tr>

            @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- ===== MODAL TAMBAH/EDIT GAME ===== --}}
<div id="modal" class="fixed inset-0 bg-black/40 backdrop-blur-sm hidden items-center justify-center z-50">
    <div class="bg-white p-6 rounded-2xl w-96 shadow-2xl">
        <h2 class="text-xl font-bold mb-4 text-gray-800" id="modalTitle">Tambah Game</h2>
        <form id="gameForm" method="POST" class="space-y-3">
            @csrf
            <input type="hidden" name="_method" id="methodField" value="POST">

            <input type="text" name="name" id="name" placeholder="Nama Game"
                class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 outline-none">

            <select name="type" id="type"
                class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 outline-none">
                <option value="">Pilih Tipe</option>
                <option value="quiz">Quiz</option>
                <option value="dragdrop">Drag Drop</option>
                <option value="puzzle">Puzzle</option>
            </select>

            <input type="number" name="xp_reward" id="xp_reward" placeholder="XP Reward"
                class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 outline-none">

            <div class="flex justify-end gap-2 pt-3">
                <button type="button" onclick="closeModal()"
                    class="bg-gray-200 px-4 py-2 rounded-lg hover:bg-gray-300 transition">Batal</button>
                <button type="submit"
                    class="bg-gradient-to-r from-indigo-500 to-purple-500 text-white px-4 py-2 rounded-lg hover:scale-105 transition">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ===== MODAL TAMBAH LEVEL (FRUIT BASKET) ===== --}}
<div id="levelModal" class="fixed inset-0 bg-black/40 backdrop-blur-sm hidden items-center justify-center z-50">
    <div class="bg-white p-6 rounded-2xl w-[560px] shadow-2xl max-h-[90vh] overflow-y-auto">
        <h2 class="text-xl font-bold mb-4 text-gray-800">🧺 Tambah Level Fruit Basket</h2>
        <form id="levelForm" method="POST" class="space-y-3">
            @csrf

            {{-- Sub Materi & Nomor Level --}}
            <div class="grid grid-cols-2 gap-3">
                <div class="col-span-2">
                    <label class="text-xs text-gray-500 mb-1 block">Sub Materi</label>
                    <select name="sub_materi_id"
                        class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 outline-none">
                        <option value="">Pilih Sub Materi</option>
                        @foreach($materials as $m)
                            <option value="{{ $m->id }}">{{ $m->judul }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="text-xs text-gray-500 mb-1 block">Nomor Level</label>
                    <input type="number" name="level_order" placeholder="1 / 2 / 3..."
                        class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 outline-none">
                </div>

                <div>
                    <label class="text-xs text-gray-500 mb-1 block">Nama Level</label>
                    <input type="text" name="nama_level" placeholder="Level Mudah"
                        class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 outline-none">
                </div>

                <div class="col-span-2">
                    <label class="text-xs text-gray-500 mb-1 block">Deskripsi Soal (Opsional)</label>
                    <textarea name="deskripsi" rows="2" placeholder="Contoh: Tangkap bilangan 'seribu delapan ratus'"
                        class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 outline-none"></textarea>
                    <p class="text-xs text-gray-400 mt-1">💡 Soal yang akan ditampilkan di game</p>
                </div>
            </div>

            <hr class="border-gray-200">
            <p class="text-xs font-semibold text-indigo-600 uppercase tracking-wider">🎮 Detail Level</p>

            <div class="grid grid-cols-2 gap-3">
                <div class="col-span-2">
                    <label class="text-xs text-gray-500 mb-1 block">Tipe Item</label>
                    <div class="flex gap-4">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="tipe_item" value="emoji" checked
                                class="w-4 h-4 text-indigo-600" onchange="toggleModalItemType(this.value)">
                            <span class="text-sm text-gray-700">🍎 Emoji (buah/icon)</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="tipe_item" value="angka"
                                class="w-4 h-4 text-indigo-600" onchange="toggleModalItemType(this.value)">
                            <span class="text-sm text-gray-700">🔢 Angka</span>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="text-xs text-gray-500 mb-1 block">Target Item</label>
                    <input type="text" name="target_item" id="modal_target_item" placeholder="🍎"
                        class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 outline-none">
                    <p class="text-xs text-gray-400 mt-1" id="modal_hint_target">Emoji: 🍎 | Angka: 1800</p>
                </div>

                <div>
                    <label class="text-xs text-gray-500 mb-1 block">Jumlah Target</label>
                    <input type="number" name="target_jumlah" placeholder="5"
                        class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 outline-none">
                </div>

                <div>
                    <label class="text-xs text-gray-500 mb-1 block">Nyawa</label>
                    <input type="number" name="lives" placeholder="3" value="3"
                        class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 outline-none">
                </div>

                <div>
                    <label class="text-xs text-gray-500 mb-1 block">Speed</label>
                    <input type="number" step="0.1" name="speed" placeholder="1" value="1"
                        class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 outline-none">
                </div>

                {{-- ✅ FIX: xp_reward yang tadinya tidak ada --}}
                <div>
                    <label class="text-xs text-gray-500 mb-1 block">XP Reward</label>
                    <input type="number" name="xp_reward" placeholder="10" value="10"
                        class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 outline-none">
                </div>

                <div class="col-span-2">
                    <label class="text-xs text-gray-500 mb-1 block">Items yang Jatuh (pisah koma)</label>
                    <input type="text" name="items" id="modal_items" placeholder="🍎,🍌,🍇"
                        class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 outline-none">
                    <p class="text-xs text-gray-400 mt-1" id="modal_hint_items">
                        Emoji: 🍎,🍌,🍇 | Angka: 100,200,1800,500
                    </p>
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-3">
                <button type="button" onclick="closeLevelModal()"
                    class="bg-gray-200 px-4 py-2 rounded-lg hover:bg-gray-300 transition">Batal</button>
                <button type="submit"
                    class="bg-gradient-to-r from-indigo-500 to-purple-500 text-white px-4 py-2 rounded-lg hover:scale-105 transition">
                    Simpan & Edit Detail →
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ===== MODAL TAMBAH PIZZA LEVEL ===== --}}
<div id="pizzaModal" class="fixed inset-0 bg-black/40 backdrop-blur-sm hidden items-center justify-center z-50">
    <div class="bg-white p-6 rounded-2xl w-[480px] shadow-2xl">
        <h2 class="text-xl font-bold mb-4 text-gray-800">🍕 Tambah Level Pizza</h2>
        <form id="pizzaForm" method="POST" class="space-y-3">
            @csrf

            <div>
                <label class="text-xs text-gray-500 mb-1 block">Sub Materi</label>
                <select name="sub_materi_id"
                    class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-orange-400 outline-none">
                    <option value="">Pilih Sub Materi</option>
                    @foreach($materials as $m)
                        <option value="{{ $m->id }}">{{ $m->judul }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="text-xs text-gray-500 mb-1 block">Urutan Level</label>
                    <input type="number" name="level_order" placeholder="1, 2, 3..."
                        class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-orange-400 outline-none">
                </div>
                <div>
                    <label class="text-xs text-gray-500 mb-1 block">Nama Level</label>
                    <input type="text" name="nama_level" placeholder="Pecahan Sederhana"
                        class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-orange-400 outline-none">
                </div>
                <div>
                    <label class="text-xs text-gray-500 mb-1 block">Nyawa</label>
                    <input type="number" name="lives" placeholder="3" value="3"
                        class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-orange-400 outline-none">
                </div>
                <div>
                    <label class="text-xs text-gray-500 mb-1 block">XP Reward</label>
                    <input type="number" name="xp_reward" placeholder="10" value="10"
                        class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-orange-400 outline-none">
                </div>
            </div>

            <p class="text-xs text-gray-400">💡 Setelah simpan, kamu akan diarahkan untuk tambah soal-soalnya.</p>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closePizzaModal()"
                    class="bg-gray-200 px-4 py-2 rounded-lg hover:bg-gray-300 transition">Batal</button>
                <button type="submit"
                    class="bg-gradient-to-r from-orange-400 to-red-400 text-white px-4 py-2 rounded-lg hover:scale-105 transition">
                    Simpan & Tambah Soal →
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function toggleLevel(id) {
    const row = document.getElementById('levels-' + id);
    const arrow = document.getElementById('arrow-' + id);
    row.classList.toggle('hidden');
    arrow.textContent = row.classList.contains('hidden') ? '▼' : '▲';
}

// === Modal Game ===
function openModal() {
    document.getElementById('modalTitle').textContent = "Tambah Game";
    document.getElementById('gameForm').action = "/admin/game/store";
    document.getElementById('methodField').value = "POST";
    document.getElementById('gameForm').reset();

    const modal = document.getElementById('modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeModal() {
    const modal = document.getElementById('modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function editGame(btn) {
    const id   = btn.dataset.id;
    const name = btn.dataset.name;
    const type = btn.dataset.type;
    const xp   = btn.dataset.xp;

    document.getElementById('modalTitle').textContent = "Edit Game";
    document.getElementById('name').value             = name;
    document.getElementById('xp_reward').value        = xp;
    document.getElementById('gameForm').action        = "/admin/game/update/" + id;
    document.getElementById('methodField').value      = "PUT";

    const modal = document.getElementById('modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');

    setTimeout(() => {
        document.getElementById('type').value = type;
    }, 50);
}

// === Modal Pizza ===
function openPizzaModal(gameId) {
    const modal = document.getElementById('pizzaModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.getElementById('pizzaForm').action = "/admin/game/" + gameId + "/pizza-levels/store";
}

function closePizzaModal() {
    const modal = document.getElementById('pizzaModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.getElementById('pizzaForm').reset();
}

// === Modal Level (Fruit Basket) ===
function openLevelModal(gameId) {
    const modal = document.getElementById('levelModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.getElementById('levelForm').action = "/admin/game/" + gameId + "/levels/store";
}

function closeLevelModal() {
    const modal = document.getElementById('levelModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.getElementById('levelForm').reset();

    // Reset ke emoji mode
    document.querySelector('input[name="tipe_item"][value="emoji"]').checked = true;
    toggleModalItemType('emoji');
}

// Toggle tipe item di modal tambah level
function toggleModalItemType(type) {
    const hintTarget  = document.getElementById('modal_hint_target');
    const hintItems   = document.getElementById('modal_hint_items');
    const targetInput = document.getElementById('modal_target_item');
    const itemsInput  = document.getElementById('modal_items');

    if (type === 'angka') {
        hintTarget.textContent  = 'Contoh: 1800, 250, 500';
        hintItems.textContent   = 'Contoh angka: 100,200,1800,500,1000';
        targetInput.placeholder = '1800';
        itemsInput.placeholder  = '100,200,1800,500,1000';
    } else {
        hintTarget.textContent  = 'Contoh: 🍎, 🍌, 🍇';
        hintItems.textContent   = 'Contoh emoji: 🍎,🍌,🍇,🍊,🍓';
        targetInput.placeholder = '🍎';
        itemsInput.placeholder  = '🍎,🍌,🍇,🍊,🍓';
    }
}
</script>

@endsection