<?php
// Simulation de données pour le dessin actuel
$currentDrawing = [
    'numDessin' => 1,
    'titre' => 'Nature morte aux fruits',
    'auteur' => 'Marie Dubois',
    'dateRemise' => '2024-01-10',
    'note' => 0,
    'commentaire' => '',
    'url' => 'https://images.unsplash.com/photo-1736843638363-aeb3924788e2?w=900&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxmZWF0dXJlZC1waG90b3MtZmVlZHwzfHx8ZW58MHx8fHx8'
];

// Simuler une évaluation existante
$existingEvaluation = [
    'note' => 4,
    'commentaire' => 'Belle utilisation des couleurs, composition équilibrée.'
];
?>

<div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6 mb-8">
    <!-- En-tête -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Évaluation du dessin</h2>
        <div class="text-sm text-gray-500 dark:text-gray-400">
            Dessin #<?php echo $currentDrawing['numDessin']; ?>
        </div>
    </div>

    <!-- Container principal avec grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Colonne de gauche : Image -->
        <div class="flex flex-col gap-2">

            <!-- Informations du dessin -->
            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Titre</p>
                        <p class="font-medium text-gray-900 dark:text-white"><?php echo $currentDrawing['titre']; ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Auteur</p>
                        <p class="font-medium text-gray-900 dark:text-white"><?php echo $currentDrawing['auteur']; ?></p>
                    </div>
                </div>
            </div>

            <!-- Image du dessin -->
            <div class="mb-4 rounded-lg flex justify-center">
                <img src="<?php echo $currentDrawing['url']; ?>"
                     alt="Dessin à évaluer"
                     onclick="openImageModal()"
                     class="w-full h-96 object-cover rounded-lg cursor-pointer hover:opacity-90 transition-opacity">
            </div>

        </div>

        <!-- Colonne de droite : Formulaire -->
        <div>
            <form action="submit_evaluation.php" method="POST" class="space-y-6">
                <input type="hidden" name="numDessin" value="<?php echo $currentDrawing['numDessin']; ?>">

                <!-- Système de notation par étoiles -->
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Note</label>
                    <div class="flex items-center space-x-1">
                        <?php for($i = 1; $i <= 5; $i++): ?>
                            <button type="button"
                                    onclick="setRating(<?php echo $i; ?>)"
                                    class="rating-star text-2xl <?php echo ($i <= $existingEvaluation['note']) ? 'text-yellow-400' : 'text-gray-300'; ?> hover:text-yellow-400 transition-colors">
                                ★
                            </button>
                        <?php endfor; ?>
                    </div>
                    <input type="hidden" name="note" id="rating" value="<?php echo $existingEvaluation['note']; ?>">
                </div>

                <!-- Zone de commentaire -->
                <div class="space-y-2">
                    <label for="commentaire" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Commentaire</label>
                    <textarea id="commentaire"
                              name="commentaire"
                              rows="8"
                              class="block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:text-white sm:text-sm"
                              placeholder="Votre commentaire..."><?php echo $existingEvaluation['commentaire']; ?></textarea>
                </div>
            </form>
        </div>
    </div>
    <!-- Boutons de navigation séparés au bas de la page -->
    <div class="border-t dark:border-gray-700 pt-6">
        <div class="flex justify-between items-center gap-4">
            <button class="flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 hover:bg-red-500 hover:border-red-500 hover:text-white dark:hover:bg-red-600 dark:hover:border-red-600 transition-colors duration-200">
                <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Quitter l'évaluateur de dessin
            </button>

            <div class="flex space-x-2">
                <button type="button" onclick="previousDrawing()" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Précédent
                </button>
                <button onclick="handleSave()" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Enregistrer l'évaluation
                </button>
                <button type="button" onclick="nextDrawing()" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Suivant
                    <svg class="ml-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Modal pour l'image -->
    <div id="imageModal" class="hidden fixed inset-0 bg-gray-600 dark:bg-gray-900 bg-opacity-50 dark:bg-opacity-70 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 max-w-4xl">
            <!-- Bouton fermer -->
            <button onclick="closeImageModal()" class="absolute top-2 right-2 text-white hover:text-gray-300 z-50">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
            <!-- Image en grand -->
            <img src="<?php echo $currentDrawing['url']; ?>"
                 alt="Dessin en grand format"
                 class="w-full h-auto rounded-lg shadow-xl">
        </div>
    </div>
</div>

<script>
async function handleSave() {
    const form = document.querySelector('form');
    const numDessin = form.querySelector('input[name="numDessin"]').value;
    const rating = document.getElementById('rating').value;
    const commentaire = document.getElementById('commentaire').value;
    
    const success = await saveEvaluation(numDessin, rating, commentaire);
    if (success) {
        // Afficher une notification de succès (optionnel)
        console.log('Sauvegarde manuelle réussie');
    }
}
async function saveEvaluation(numDessin, rating, commentaire) {
    try {
        // Afficher l'indicateur de sauvegarde
        showSaveStatus();
        
        const formData = new FormData();
        formData.append('numDessin', numDessin);
        formData.append('note', rating);
        formData.append('commentaire', commentaire);
        
        const response = await fetch('submit_evaluation.php', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        
        const data = await response.json();
        
        if (!response.ok) {
            throw new Error(data.message || 'Erreur lors de la sauvegarde');
        }
        
        console.log('Sauvegarde réussie:', data);
        
        // Cacher l'indicateur après la sauvegarde
        setTimeout(hideSaveStatus, 500);
        
        // Afficher un message de succès (optionnel)
        if (data.success) {
            // Vous pouvez ajouter ici un toast ou une notification
            console.log('Évaluation enregistrée avec succès');
        }
        
        return true;
    } catch (error) {
        console.error('Erreur lors de la sauvegarde:', error);
        
        // Cacher l'indicateur de sauvegarde
        hideSaveStatus();
        
        // Afficher un message d'erreur à l'utilisateur (optionnel)
        alert('Une erreur est survenue lors de la sauvegarde. Veuillez réessayer.');
        
        return false;
    }
}

// Fonction debounce améliorée
function debounce(func, wait) {
    let timeout;
    return function (...args) {
        clearTimeout(timeout);
        timeout = setTimeout(() => func.apply(this, args), wait);
    };
}

// Initialisation au chargement du document
document.addEventListener('DOMContentLoaded', function() {
    const SAVE_DELAY = 2000; // 2 secondes
    const form = document.getElementById('evaluationForm');
    const commentaireTextarea = document.getElementById('commentaire');
    const ratingInput = document.getElementById('rating');
    
    // Fonction de sauvegarde debounced
    const debouncedSave = debounce(async () => {
        const numDessin = form.querySelector('input[name="numDessin"]').value;
        const rating = ratingInput.value;
        const commentaire = commentaireTextarea.value;
        
        await saveEvaluation(numDessin, rating, commentaire);
    }, SAVE_DELAY);
    
    // Écouteurs d'événements pour les changements
    if (commentaireTextarea) {
        commentaireTextarea.addEventListener('input', debouncedSave);
    }
    
    if (ratingInput) {
        ratingInput.addEventListener('change', debouncedSave);
    }
    
    // Gestionnaire de formulaire pour éviter la soumission par défaut
    if (form) {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            const numDessin = this.querySelector('input[name="numDessin"]').value;
            const rating = ratingInput.value;
            const commentaire = commentaireTextarea.value;
            
            const success = await saveEvaluation(numDessin, rating, commentaire);
            if (success) {
                // Redirection ou autre action après la sauvegarde réussie
                console.log('Sauvegarde finale réussie');
            }
        });
    }
});

// Fonction mise à jour pour setRating
function setRating(rating) {
    const ratingInput = document.getElementById('rating');
    if (ratingInput) {
        ratingInput.value = rating;
        const stars = document.querySelectorAll('.rating-star');
        stars.forEach((star, index) => {
            star.classList.toggle('text-yellow-400', index < rating);
            star.classList.toggle('text-gray-300', index >= rating);
        });
        
        // Déclencher l'événement change pour activer la sauvegarde automatique
        ratingInput.dispatchEvent(new Event('change'));
    }
}

// Fonctions utilitaires pour le statut de sauvegarde
function showSaveStatus() {
    const saveStatus = document.getElementById('saveStatus');
    if (saveStatus) {
        saveStatus.classList.remove('hidden');
    }
}

function hideSaveStatus() {
    const saveStatus = document.getElementById('saveStatus');
    if (saveStatus) {
        saveStatus.classList.add('hidden');
    }
}
</script>