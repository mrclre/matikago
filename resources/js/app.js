import './bootstrap';
import { getSettingsPopup } from './settings-popup.js';

window.showSettings = function() {
    let popupContainer = document.getElementById('settings-popup-container');
    
    if (!popupContainer) {
        popupContainer = document.createElement('div');
        popupContainer.id = 'settings-popup-container';
        popupContainer.innerHTML = getSettingsPopup();
        document.body.appendChild(popupContainer);

        initSettingsEvents();
        loadSettings();
    }

    document.getElementById('settingsPopup').classList.remove('hidden');
}

window.closeSettings = function() {
    document.getElementById('settingsPopup').classList.add('hidden');
}

function initSettingsEvents() {
    const soundRange = document.getElementById('soundRange');
    const soundValue = document.getElementById('soundValue');

    const musicRange = document.getElementById('musicRange');
    const musicValue = document.getElementById('musicValue');

    soundRange.addEventListener('input', () => {
        soundValue.textContent = soundRange.value + '%';
    });

    musicRange.addEventListener('input', () => {
        musicValue.textContent = musicRange.value + '%';
    });
}

window.saveSettings = function() {
    const settings = {
        sound: document.getElementById('soundRange').value,
        music: document.getElementById('musicRange').value,
        notifications: document.getElementById('notifToggle').checked,
        language: document.getElementById('languageSelect').value
    };

    localStorage.setItem('matikaSettings', JSON.stringify(settings));
    alert('Settings berhasil disimpan! ✅');
    closeSettings();
}

function loadSettings() {
    const saved = localStorage.getItem('matikaSettings');

    if (!saved) return;

    const settings = JSON.parse(saved);

    document.getElementById('soundRange').value = settings.sound;
    document.getElementById('soundValue').textContent = settings.sound + '%';

    document.getElementById('musicRange').value = settings.music;
    document.getElementById('musicValue').textContent = settings.music + '%';

    document.getElementById('notifToggle').checked = settings.notifications;
    document.getElementById('languageSelect').value = settings.language;
}
