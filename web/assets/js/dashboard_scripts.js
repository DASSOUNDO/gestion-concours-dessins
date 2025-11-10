// dashboard_scripts.js

// Gestion du Dark Mode
function toggleDarkMode() {
    document.documentElement.classList.toggle('dark');
    // Optionnel : sauvegarder la préférence dans localStorage
    const isDark = document.documentElement.classList.contains('dark');
    localStorage.setItem('darkMode', isDark);
}

// Charger la préférence de thème au chargement
document.addEventListener('DOMContentLoaded', function() {
    if (localStorage.getItem('darkMode') === 'true' ||
        (!localStorage.getItem('darkMode') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.classList.add('dark');
    }
});

// Gestion des modales
function toggleInfosModal() {
    const modal = document.getElementById('infosModal');
    modal.classList.toggle('hidden');
}

function toggleLogoutModal() {
    const modal = document.getElementById('logoutModal');
    modal.classList.toggle('hidden');
}

function logout() {
    window.location.href = 'logout.php';
}

// Gérer la fermeture des modales en cliquant en dehors
window.onclick = function(event) {
    const infosModal = document.getElementById('infosModal');
    const logoutModal = document.getElementById('logoutModal');

    if (event.target == infosModal) {
        infosModal.classList.add('hidden');
    }
    if (event.target == logoutModal) {
        logoutModal.classList.add('hidden');
    }
}

// Gérer la fermeture avec la touche Echap
document.addEventListener('keydown', function(event) {
    if (event.key === "Escape") {
        document.getElementById('infosModal').classList.add('hidden');
        document.getElementById('logoutModal').classList.add('hidden');
    }
});