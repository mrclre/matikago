<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Matika Go - Event</title>
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Custom config untuk font lucu (Comic Sans) -->
    <script>
        tailwind.config = {
        theme: {
            extend: {
            colors: {
                'sky-blue': '#87CEEB',
                'bright-yellow': '#FFD700',
                'bright-orange': '#FFA500',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-sky-300 font-comic min-h-screen flex flex-col relative overflow-y-auto">
    <!-- Navbar -->
    @include('Components.Navbar')

    <!-- spacer biar ga ketutup -->
    <div class="pt-24"></div>

    @include('Components.Floatingbutton')

<!-- Konten Event -->
<div class="flex-1 p-8">
    <h1 class="text-3xl font-bold text-center text-blue-800 mb-8">🎉 Event</h1>
    
    <!-- Event Aktif (Big Banner) -->
    <div class="mb-8">
        <h2 class="text-xl font-bold text-blue-800 mb-4">🔥 Event Aktif</h2>
        
        <!-- Banner Event Utama -->
        <div class="bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl shadow-2xl p-8 text-white relative overflow-hidden">
            <!-- Decoration -->
            <div class="absolute top-4 right-4 text-6xl opacity-50">🎊</div>
            <div class="absolute bottom-4 left-4 text-5xl opacity-50">🎁</div>
            
            <div class="relative z-10">
                <div class="bg-yellow-400 text-purple-800 font-bold px-4 py-1 rounded-full inline-block mb-3">
                    ⏰ Berakhir dalam 3 hari
                </div>
                <h3 class="text-3xl font-bold mb-2">Event Spesial Merdeka Belajar!</h3>
                <p class="text-lg mb-4">Selesaikan soal pecahan dan bangun ruang untuk dapat reward eksklusif!</p>
                
                <!-- Progress -->
                <div class="bg-white/30 rounded-full h-4 mb-4 w-full max-w-md">
                    <div class="bg-yellow-300 h-4 rounded-full" style="width: 65%"></div>
                </div>
                <p class="text-sm mb-4">Progres: 65% (650/1000 poin)</p>
                
                <button class="bg-yellow-400 hover:bg-yellow-500 text-purple-800 font-bold py-2 px-6 rounded-full shadow-lg hover:scale-105 transition">
                    🎮 Main Sekarang
                </button>
            </div>
        </div>
    </div>
    
    <!-- Event Kecil Aktif -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <!-- Event 1 -->
        <div class="bg-white rounded-2xl shadow-lg p-6 border-2 border-green-300">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center space-x-3">
                    <div class="text-3xl">🌟</div>
                    <div>
                        <h3 class="font-bold text-green-700">Bonus Koin Harian</h3>
                        <p class="text-sm text-gray-500">Setiap hari</p>
                    </div>
                </div>
                <span class="bg-green-400 text-white text-xs px-3 py-1 rounded-full">Aktif</span>
            </div>
            <p class="text-gray-600 mb-3">Dapat 50 koin gratis setiap hari dengan login!</p>
            <button class="w-full bg-green-400 hover:bg-green-500 text-white font-bold py-2 rounded-full">
                📥 Klaim
            </button>
        </div>
        
        <!-- Event 2 -->
        <div class="bg-white rounded-2xl shadow-lg p-6 border-2 border-yellow-300">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center space-x-3">
                    <div class="text-3xl">🔥</div>
                    <div>
                        <h3 class="font-bold text-yellow-700">Streak 7 Hari</h3>
                        <p class="text-sm text-gray-500">Hingga 31 Desember</p>
                    </div>
                </div>
                <span class="bg-yellow-400 text-white text-xs px-3 py-1 rounded-full">Aktif</span>
            </div>
            <p class="text-gray-600 mb-3">Belajar 7 hari berturut-turut dapat 500 koin!</p>
            <div class="flex justify-between items-center">
                <div class="flex space-x-1">
                    <span class="text-2xl">✅</span>
                    <span class="text-2xl">✅</span>
                    <span class="text-2xl">✅</span>
                    <span class="text-2xl opacity-30">⬜</span>
                    <span class="text-2xl opacity-30">⬜</span>
                    <span class="text-2xl opacity-30">⬜</span>
                    <span class="text-2xl opacity-30">⬜</span>
                </div>
                <span class="text-sm text-gray-500">3/7</span>
            </div>
        </div>
        
        <!-- Event 3 -->
        <div class="bg-white rounded-2xl shadow-lg p-6 border-2 border-blue-300">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center space-x-3">
                    <div class="text-3xl">🏆</div>
                    <div>
                        <h3 class="font-bold text-blue-700">Turnamen Pecahan</h3>
                        <p class="text-sm text-gray-500">15-20 Desember</p>
                    </div>
                </div>
                <span class="bg-blue-400 text-white text-xs px-3 py-1 rounded-full">Aktif</span>
            </div>
            <p class="text-gray-600 mb-3">Ikuti турнир и menangkan badge eksklusif!</p>
            <button class="w-full bg-blue-400 hover:bg-blue-500 text-white font-bold py-2 rounded-full">
                🏅 Ikutan
            </button>
        </div>
        
        <!-- Event 4 -->
        <div class="bg-white rounded-2xl shadow-lg p-6 border-2 border-purple-300">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center space-x-3">
                    <div class="text-3xl">🎄</div>
                    <div>
                        <h3 class="font-bold text-purple-700">Event Natal</h3>
                        <p class="text-sm text-gray-500">20-26 Desember</p>
                    </div>
                </div>
                <span class="bg-purple-400 text-white text-xs px-3 py-1 rounded-full">Akan Datang</span>
            </div>
            <p class="text-gray-600 mb-3">Siap-siap! Banyak hadiah menarik menunggumu~</p>
            <button class="w-full bg-purple-400 hover:bg-purple-500 text-white font-bold py-2 rounded-full">
                🔔 Ingatkan Aku
            </button>
        </div>
    </div>
    
    <!-- Event Akan Datang -->
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <h2 class="text-xl font-bold text-blue-800 mb-4">📅 Event Akan Datang</h2>
        <div class="space-y-3">
            <!-- Event 1 -->
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                <div class="flex items-center space-x-4">
                    <div class="text-3xl">🎃</div>
                    <div>
                        <div class="font-bold text-gray-800">Event Halloween Spec</div>
                        <div class="text-sm text-gray-500">Januari 2025</div>
                    </div>
                </div>
                <div class="text-right">
                    <div class="font-bold text-yellow-600">🎁 1000 Koin</div>
                </div>
            </div>
            
            <!-- Event 2 -->
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                <div class="flex items-center space-x-4">
                    <div class="text-3xl">🥳</div>
                    <div>
                        <div class="font-bold text-gray-800">Ulang Tahun Matika Go</div>
                        <div class="text-sm text-gray-500">Februari 2025</div>
                    </div>
                </div>
                <div class="text-right">
                    <div class="font-bold text-yellow-600">🎁 Badge Eksklusif</div>
                </div>
            </div>
            
            <!-- Event 3 -->
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                <div class="flex items-center space-x-4">
                    <div class="text-3xl">🌸</div>
                    <div>
                        <div class="font-bold text-gray-800">Event Musim Semi</div>
                        <div class="text-sm text-gray-500">Maret 2025</div>
                    </div>
                </div>
                <div class="text-right">
                    <div class="font-bold text-yellow-600">🎁 500 Gems</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Reward Event -->
    <div class="mt-8 bg-white rounded-2xl shadow-lg p-6">
        <h2 class="text-xl font-bold text-blue-800 mb-4">🎁 Reward yang Bisa Diperoleh</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="text-center p-4 bg-yellow-100 rounded-xl">
                <div class="text-4xl mb-2">🪙</div>
                <div class="font-bold text-yellow-700">500-2000 Koin</div>
            </div>
            <div class="text-center p-4 bg-purple-100 rounded-xl">
                <div class="text-4xl mb-2">💎</div>
                <div class="font-bold text-purple-700">50-100 Gems</div>
            </div>
            <div class="text-center p-4 bg-pink-100 rounded-xl">
                <div class="text-4xl mb-2">🎖️</div>
                <div class="font-bold text-pink-700">Badge Spesial</div>
            </div>
            <div class="text-center p-4 bg-blue-100 rounded-xl">
                <div class="text-4xl mb-2">👕</div>
                <div class="font-bold text-blue-700">Avatar Baru</div>
            </div>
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