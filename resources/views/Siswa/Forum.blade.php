<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matika Go - Forum</title>
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Custom config untuk font lucu (Comic Sans) -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'comic': ['Comic Sans MS', 'cursive'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-sky-300 font-comic min-h-screen flex flex-col relative overflow-y-auto">
    <!-- Navbar -->
    <nav class="bg-blue-500 shadow-lg p-4 flex items-center justify-between">
        <!-- Logo di kiri -->
        <div class="text-2xl font-bold text-yellow-400 drop-shadow-lg">
            Matika Go
        </div>    
            <div class="flex items-center space-x-6">
        <button class="text-white font-bold hover:text-yellow-300 transition" onclick="window.location.href='shop'">Shop</button>
        <button class="text-white font-bold hover:text-yellow-300 transition" onclick="window.location.href='achievement'">Achievement</button>
        <button class="text-white font-bold hover:text-yellow-300 transition" onclick="window.location.href='quest'">Quest</button>
        <button class="text-white font-bold hover:text-yellow-300 transition" onclick="window.location.href='forum'">Forum</button>
        <div class="text-white font-bold">Total Koin: 1500</div>
    </div>
    
    <div class="bg-pink-400 text-white font-bold py-2 px-4 rounded-full shadow-lg flex items-center space-x-2">
        <span>👤 Profil</span>
        <span>Level 5</span>
    </div>
</nav>

<!-- Konten Forum -->
<div class="flex-1 p-8">
    <h1 class="text-3xl font-bold text-center text-blue-800 mb-8">💬 Forum</h1>
    
    <!-- Forum Categories -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <!-- Kategori 1: General -->
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <div class="flex items-center space-x-3 mb-4">
                <div class="text-3xl">🎮</div>
                <div>
                    <h2 class="text-xl font-bold text-blue-800">General Discussion</h2>
                    <p class="text-gray-500 text-sm">Ngobrol tentang Matika Go</p>
                </div>
            </div>
            <div class="space-y-2">
                <div class="flex items-center justify-between p-2 hover:bg-gray-100 rounded-lg cursor-pointer">
                    <div class="flex items-center space-x-2">
                        <span>📌</span>
                        <span class="text-gray-700">Pengumuman: Event Spesial!</span>
                    </div>
                    <span class="text-xs text-gray-500">2 jam lalu</span>
                </div>
                <div class="flex items-center justify-between p-2 hover:bg-gray-100 rounded-lg cursor-pointer">
                    <div class="flex items-center space-x-2">
                        <span>💬</span>
                        <span class="text-gray-700">Siapa yang suka main game ini?</span>
                    </div>
                    <span class="text-xs text-gray-500">5 jam lalu</span>
                </div>
                <div class="flex items-center justify-between p-2 hover:bg-gray-100 rounded-lg cursor-pointer">
                    <div class="flex items-center space-x-2">
                        <span>💬</span>
                        <span class="text-gray-700">Cerita pengalaman belajar</span>
                    </div>
                    <span class="text-xs text-gray-500">1 hari lalu</span>
                </div>
            </div>
        </div>
        
        <!-- Kategori 2: Tips & Tricks -->
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <div class="flex items-center space-x-3 mb-4">
                <div class="text-3xl">💡</div>
                <div>
                    <h2 class="text-xl font-bold text-blue-800">Tips & Tricks</h2>
                    <p class="text-gray-500 text-sm">Bagi tips agar cepat naik level</p>
                </div>
            </div>
            <div class="space-y-2">
                <div class="flex items-center justify-between p-2 hover:bg-gray-100 rounded-lg cursor-pointer">
                    <div class="flex items-center space-x-2">
                        <span>⭐</span>
                        <span class="text-gray-700">Cara dapat koin cepat!</span>
                    </div>
                    <span class="text-xs text-gray-500">3 jam lalu</span>
                </div>
                <div class="flex items-center justify-between p-2 hover:bg-gray-100 rounded-lg cursor-pointer">
                    <div class="flex items-center space-x-2">
                        <span>⭐</span>
                        <span class="text-gray-700">Tips belajar pecahan</span>
                    </div>
                    <span class="text-xs text-gray-500">6 jam lalu</span>
                </div>
                <div class="flex items-center justify-between p-2 hover:bg-gray-100 rounded-lg cursor-pointer">
                    <div class="flex items-center space-x-2">
                        <span>⭐</span>
                        <span class="text-gray-700">Cara dapat badge rare</span>
                    </div>
                    <span class="text-xs text-gray-500">1 hari lalu</span>
                </div>
            </div>
        </div>
        
        <!-- Kategori 3: Help -->
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <div class="flex items-center space-x-3 mb-4">
                <div class="text-3xl">❓</div>
                <div>
                    <h2 class="text-xl font-bold text-blue-800">Help / Pertanyaan</h2>
                    <p class="text-gray-500 text-sm">Tanya jawab kesulitan game</p>
                </div>
            </div>
            <div class="space-y-2">
                <div class="flex items-center justify-between p-2 hover:bg-gray-100 rounded-lg cursor-pointer">
                    <div class="flex items-center space-x-2">
                        <span>❓</span>
                        <span class="text-gray-700">Gimana cara mengerjakan soal?</span>
                    </div>
                    <span class="text-xs text-gray-500">30 menit lalu</span>
                </div>
                <div class="flex items-center justify-between p-2 hover:bg-gray-100 rounded-lg cursor-pointer">
                    <div class="flex items-center space-x-2">
                        <span>❓</span>
                        <span class="text-gray-700">Kenapa koin saya berkurang?</span>
                    </div>
                    <span class="text-xs text-gray-500">2 hari lalu</span>
                </div>
            </div>
        </div>
        
        <!-- Kategori 4: Share -->
        <div class="bg-white rounded-2xl shadow-lg p-6">
            <div class="flex items-center space-x-3 mb-4">
                <div class="text-3xl">🏆</div>
                <div>
                    <h2 class="text-xl font-bold text-blue-800">Achievement Share</h2>
                    <p class="text-gray-500 text-sm">Tunjukkan prestasimu!</p>
                </div>
            </div>
            <div class="space-y-2">
                <div class="flex items-center justify-between p-2 hover:bg-gray-100 rounded-lg cursor-pointer">
                    <div class="flex items-center space-x-2">
                        <span>🎖️</span>
                        <span class="text-gray-700">Baru dapat badge Math Master!</span>
                    </div>
                    <span class="text-xs text-gray-500">1 jam lalu</span>
                </div>
                <div class="flex items-center justify-between p-2 hover:bg-gray-100 rounded-lg cursor-pointer">
                    <div class="flex items-center space-x-2">
                        <span>🎖️</span>
                        <span class="text-gray-700">Reach Level 10!</span>
                    </div>
                    <span class="text-xs text-gray-500">4 jam lalu</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Posts -->
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <h2 class="text-xl font-bold text-blue-800 mb-4">📝 Post Terbaru</h2>
        <div class="space-y-4">
            <!-- Post 1 -->
            <div class="flex items-start space-x-4 p-4 bg-gray-50 rounded-xl hover:bg-gray-100 cursor-pointer">
                <div class="bg-pink-400 rounded-full w-12 h-12 flex items-center justify-center text-white font-bold">A</div>
                <div class="flex-1">
                    <div class="flex items-center space-x-2 mb-1">
                        <span class="font-bold text-gray-800">Ahmad</span>
                        <span class="bg-yellow-400 text-xs px-2 py-0.5 rounded-full text-white">Level 8</span>
                    </div>
                    <p class="text-gray-600">Wahai teman-teman! Siapa yang sudah mencoba event terbaru? Sangat seru nih! 🎉</p>
                    <div class="flex items-center space-x-4 mt-2 text-sm text-gray-500">
                        <span>👍 12</span>
                        <span>💬 5</span>
                        <span>🕐 2 jam lalu</span>
                    </div>
                </div>
            </div>
            
            <!-- Post 2 -->
            <div class="flex items-start space-x-4 p-4 bg-gray-50 rounded-xl hover:bg-gray-100 cursor-pointer">
                <div class="bg-green-400 rounded-full w-12 h-12 flex items-center justify-center text-white font-bold">S</div>
                <div class="flex-1">
                    <div class="flex items-center space-x-2 mb-1">
                        <span class="font-bold text-gray-800">Siti</span>
                        <span class="bg-purple-400 text-xs px-2 py-0.5 rounded-full text-white">Level 5</span>
                    </div>
                    <p class="text-gray-600">Bagi yang mau tahu cara dapat koin cepat: selesaikan quest harian terus! Semangat belajar! 💪</p>
                    <div class="flex items-center space-x-4 mt-2 text-sm text-gray-500">
                        <span>👍 24</span>
                        <span>💬 8</span>
                        <span>🕐 5 jam lalu</span>
                    </div>
                </div>
            </div>
            
            <!-- Post 3 -->
            <div class="flex items-start space-x-4 p-4 bg-gray-50 rounded-xl hover:bg-gray-100 cursor-pointer">
                <div class="bg-blue-400 rounded-full w-12 h-12 flex items-center justify-center text-white font-bold">B</div>
                <div class="flex-1">
                    <div class="flex items-center space-x-2 mb-1">
                        <span class="font-bold text-gray-800">Budi</span>
                        <span class="bg-green-400 text-xs px-2 py-0.5 rounded-full text-white">Level 3</span>
                    </div>
                    <p class="text-gray-600">Mau tanya, di pulau pecahan itu soal-nya sulit banget ga ya? Still learning 😅</p>
                    <div class="flex items-center space-x-4 mt-2 text-sm text-gray-500">
                        <span>👍 5</span>
                        <span>💬 3</span>
                        <span>🕐 1 hari lalu</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Button New Post -->
        <div class="mt-6 text-center">
            <button class="bg-green-400 hover:bg-green-500 text-white font-bold py-3 px-8 rounded-full shadow-lg hover:scale-105 transition text-lg">
                ✏️ Buat Post Baru
            </button>
        </div>
    </div>
</div>

<!-- Event & Settings -->
<div class="absolute bottom-5 right-5 flex space-x-4">
    <button class="bg-yellow-400 hover:bg-yellow-500 text-white font-bold py-2 px-4 rounded-full shadow-lg hover:scale-110 transition">
        🎉 Event
    </button>
    <button class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded-full shadow-lg hover:scale-110 transition">
        ⚙️ Settings
    </button>
</div>
</body>
</html>