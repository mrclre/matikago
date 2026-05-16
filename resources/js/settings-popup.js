export function getSettingsPopup() {
    return `
        <div id="settingsPopup" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4 overflow-hidden">
                
                <div class="bg-blue-500 p-4 flex items-center justify-between">
                    <h2 class="text-xl font-bold text-white">⚙️ Settings</h2>
                    <button onclick="closeSettings()" class="text-white text-2xl">&times;</button>
                </div>

                <div class="p-6 space-y-4">
                    
                    <!-- Sound -->
                    <div>
                        <label class="font-bold text-gray-700">Sound</label>
                        <input id="soundRange" type="range" min="0" max="100" value="50" class="w-full">
                        <span id="soundValue" class="text-sm text-gray-500">50%</span>
                    </div>

                    <!-- Music -->
                    <div>
                        <label class="font-bold text-gray-700">Music</label>
                        <input id="musicRange" type="range" min="0" max="100" value="70" class="w-full">
                        <span id="musicValue" class="text-sm text-gray-500">70%</span>
                    </div>

                    <!-- Notification -->
                    <div>
                        <label>
                            <input id="notifToggle" type="checkbox" checked>
                            Notifications
                        </label>
                    </div>

                    <!-- Language -->
                    <div>
                        <select id="languageSelect" class="bg-gray-100 border border-gray-300 rounded-lg px-3 py-2 w-full">
                            <option value="Indonesia">Indonesia</option>
                            <option value="English">English</option>
                        </select>
                    </div>

                    <button onclick="saveSettings()" class="bg-green-500 text-white px-4 py-2 rounded w-full">
                        Simpan
                    </button>

                </div>
            </div>
        </div>
    `;
}
