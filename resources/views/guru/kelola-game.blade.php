@extends('layouts.admin')

@section('title', 'Kelola Game')

@section('content')

<div class="p-6">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">🎮 Kelola Game</h1>

        <button onclick="openModal()"
            class="bg-indigo-500 text-white px-5 py-2 rounded-xl shadow hover:bg-indigo-600">
            + Tambah Game
        </button>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- Table -->
    <div class="bg-white rounded-2xl shadow p-6">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-100 text-gray-600">
                    <th class="p-3">No</th>
                    <th class="p-3">Nama</th>
                    <th class="p-3">Sub Materi</th>
                    <th class="p-3">Tipe</th>
                    <th class="p-3">XP</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($games as $i => $game)
                <tr class="border-b">
                    <td class="p-3">{{ $i+1 }}</td>
                    <td class="p-3">{{ $game->name }}</td>
                    <td class="p-3">{{ $game->subMateri->judul ?? '-' }}</td>
                    <td class="p-3">{{ $game->type }}</td>
                    <td class="p-3">{{ $game->xp_reward }}</td>
                    <td class="p-3">
                        <button onclick='editGame(@json($game))'
                            class="text-blue-500">Edit</button>

                        <form action="/admin/game/delete/{{ $game->id }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-500"
                                onclick="return confirm('Yakin hapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

<!-- MODAL -->
<div id="modal" class="fixed inset-0 bg-black/50 hidden items-center justify-center">

    <div class="bg-white p-6 rounded-xl w-96">

        <h2 class="text-xl font-bold mb-4">Form Game</h2>

        <form id="gameForm" method="POST">
            @csrf
            <input type="hidden" name="_method" id="methodField" value="POST">

            <input type="text" name="name" id="name"
                placeholder="Nama Game" class="w-full mb-3 border p-2 rounded">

            <select name="sub_materi_id" id="sub_materi_id"
                class="w-full mb-3 border p-2 rounded">
                <option value="">Pilih Sub Materi</option>
                @foreach($materials as $m)
                    <option value="{{ $m->id }}">{{ $m->judul }}</option>
                @endforeach
            </select>

            <select name="type" id="type"
                class="w-full mb-3 border p-2 rounded">
                <option value="">Pilih Tipe</option>
                <option value="quiz">Quiz</option>
                <option value="dragdrop">Drag Drop</option>
                <option value="puzzle">Puzzle</option>
            </select>

            <input type="number" name="xp_reward" id="xp_reward"
                placeholder="XP Reward" class="w-full mb-3 border p-2 rounded">

            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeModal()"
                    class="bg-gray-300 px-3 py-1 rounded">Batal</button>

                <button class="bg-indigo-500 text-white px-3 py-1 rounded">
                    Simpan
                </button>
            </div>
        </form>

    </div>

</div>

<div id="levelModal" class="fixed inset-0 bg-black/40 backdrop-blur-sm hidden items-center justify-center z-50">
    <div class="bg-white p-6 rounded-2xl w-[480px] shadow-2xl">
        <h2 class="text-xl font-bold mb-4 text-gray-800">➕ Tambah Level & Sub Materi</h2>
        <form id="levelForm" method="POST" class="space-y-3">
            @csrf

            {{-- Sub Materi --}}
            <select name="sub_materi_id"
                class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 outline-none">
                <option value="">Pilih Sub Materi</option>
                @foreach($materials as $m)
                    <option value="{{ $m->id }}">{{ $m->judul }}</option>
                @endforeach
            </select>

            <div class="grid grid-cols-2 gap-3">
                {{-- Nomor Level --}}
                <input type="number" name="level_number" placeholder="Nomor Level (1, 2, 3...)"
                    class="border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 outline-none">

                {{-- Nama Level --}}
                <input type="text" name="nama_level" placeholder="Nama Level"
                    class="border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 outline-none">

                {{-- Target Item --}}
                <input type="text" name="target_item" placeholder="Target Item (🍎)"
                    class="border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 outline-none">

                {{-- Jumlah Target --}}
                <input type="number" name="target_jumlah" placeholder="Jumlah Target"
                    class="border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 outline-none">

                {{-- Lives --}}
                <input type="number" name="lives" placeholder="Nyawa"
                    class="border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 outline-none">

                {{-- Speed --}}
                <input type="number" name="speed" placeholder="Speed"
                    class="border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 outline-none">
            </div>

            {{-- Items --}}
            <input type="text" name="items" placeholder="Items dipisah koma (🍎,🍌,🍇)"
                class="w-full border border-gray-300 p-2 rounded-lg focus:ring-2 focus:ring-indigo-400 outline-none">

            <p class="text-xs text-gray-400">
                💡 Setelah simpan, kamu akan langsung diarahkan ke halaman edit soal level ini.
            </p>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeLevelModal()"
                    class="bg-gray-200 px-4 py-2 rounded-lg hover:bg-gray-300 transition">Batal</button>
                <button class="bg-gradient-to-r from-indigo-500 to-purple-500 text-white px-4 py-2 rounded-lg hover:scale-105 transition">
                    Simpan & Edit Soal →
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal() {
    document.getElementById('modal').classList.remove('hidden');

    // RESET → MODE TAMBAH
    document.getElementById('gameForm').reset();
    document.getElementById('gameForm').action = "/admin/game/store";
    document.getElementById('methodField').value = "POST";
}

function closeModal() {
    document.getElementById('modal').classList.add('hidden');
}

function editGame(game) {
    openModal();

    document.getElementById('name').value = game.name;
    document.getElementById('sub_materi_id').value = game.sub_materi_id;
    document.getElementById('type').value = game.type;
    document.getElementById('xp_reward').value = game.xp_reward;

    // 🔥 SWITCH KE UPDATE
    document.getElementById('gameForm').action = "/admin/game/update/" + game.id;
    document.getElementById('methodField').value = "PUT";
}
</script>

@endsection