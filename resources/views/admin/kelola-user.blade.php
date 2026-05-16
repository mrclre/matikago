@extends('layouts.admin')

@section('title', 'Kelola User')

@section('content')

<div class="p-6">

    <!-- ALERT SUCCESS -->
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    <!-- Judul -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            👥 Kelola User
        </h1>

        <button onclick="openModal()" class="bg-blue-500 text-white px-5 py-2 rounded-xl shadow hover:bg-blue-600">
            + Tambah User
        </button>
    </div>

    <!-- SEARCH & FILTER -->
    <form method="GET" action="/admin/kelola-user" class="mb-4 flex gap-3">
        <input 
            type="text" 
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari nama atau email..."
            class="border p-2 rounded w-1/3"
        >

        <select name="role" class="border p-2 rounded">
            <option value="">Semua Role</option>
            <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="guru" {{ request('role') == 'guru' ? 'selected' : '' }}>Guru</option>
            <option value="siswa" {{ request('role') == 'siswa' ? 'selected' : '' }}>Siswa</option>
        </select>

        <button class="bg-blue-500 text-white px-4 rounded">
            Cari
        </button>
    </form>

    <!-- TABEL -->
    <div class="bg-white rounded-2xl shadow p-6">
        <div class="overflow-x-auto">
            <table class="w-full text-left">

                <thead>
                    <tr class="bg-gray-100 text-gray-600">
                        <th class="p-3">No</th>
                        <th class="p-3">Nama</th>
                        <th class="p-3">Email</th>
                        <th class="p-3">Role</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($users as $index => $user)
                    <tr class="border-b hover:bg-gray-50">

                        <td class="p-3">
                            {{ method_exists($users,'firstItem') ? $users->firstItem() + $index : $index + 1 }}
                        </td>

                        <td class="p-3">{{ $user->name }}</td>
                        <td class="p-3">{{ $user->email }}</td>

                        <td class="p-3">
                            <span class="px-3 py-1 rounded-full text-sm
                                {{ $user->role == 'admin' ? 'bg-red-100 text-red-600' : '' }}
                                {{ $user->role == 'guru' ? 'bg-blue-100 text-blue-600' : '' }}
                                {{ $user->role == 'siswa' ? 'bg-green-100 text-green-600' : '' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>

                        <td class="p-3 space-x-2">
                            <button onclick='editUser(@json($user))' class="text-blue-500">
                                Edit
                            </button>

                            <form action="/admin/user/delete/{{ $user->id }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Yakin hapus user ini?')" class="text-red-500">
                                    Hapus
                                </button>
                            </form>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center p-4 text-gray-500">
                            Data tidak ditemukan
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>

            <!-- PAGINATION -->
            <div class="mt-4">
                {{ $users->links() }}
            </div>

        </div>
    </div>

</div>

<!-- MODAL -->
<div id="modal" class="fixed inset-0 bg-black/50 hidden justify-center items-center">

    <div class="bg-white p-6 rounded-2xl w-96">

        <h2 class="text-xl font-bold mb-4">Tambah / Edit User</h2>

        <form id="userForm" method="POST" action="/admin/user/store">
            @csrf

            <input type="text" name="name" id="name" placeholder="Nama"
                class="w-full mb-3 p-2 border rounded" required>

            <input type="email" name="email" id="email" placeholder="Email"
                class="w-full mb-3 p-2 border rounded" required>

            <input type="password" name="password" id="password" placeholder="Password"
                class="w-full mb-3 p-2 border rounded">

            <select name="role" id="role" class="w-full mb-4 p-2 border rounded">
                <option value="admin">Admin</option>
                <option value="guru">Guru</option>
                <option value="siswa">Siswa</option>
            </select>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-300 rounded">
                    Batal
                </button>
                <button class="px-4 py-2 bg-blue-500 text-white rounded">
                    Simpan
                </button>
            </div>

        </form>

    </div>

</div>

<script>
function openModal() {
    document.getElementById('modal').classList.remove('hidden');
    document.getElementById('modal').classList.add('flex');

    document.getElementById('userForm').action = "/admin/user/store";
    document.getElementById('userForm').reset();
}

function closeModal() {
    document.getElementById('modal').classList.add('hidden');
    document.getElementById('modal').classList.remove('flex');
}

function editUser(user) {
    openModal();

    document.getElementById('name').value = user.name;
    document.getElementById('email').value = user.email;
    document.getElementById('role').value = user.role;

    document.getElementById('password').value = '';

    document.getElementById('userForm').action = "/admin/user/update/" + user.id;
}
</script>

@endsection