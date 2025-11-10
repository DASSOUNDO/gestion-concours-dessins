<!-- evaluation_page.php -->
<?php
// Assurez-vous que la session est démarrée si nécessaire
// session_start();
?>

<!-- Styles -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.tailwindcss.com" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<style>
    .image-transition {
        transition: transform 0.5s ease, opacity 0.5s ease;
    }

    .image-enter {
        opacity: 0;
        transform: scale(0.95);
    }

    .image-enter-active {
        opacity: 1;
        transform: scale(1);
    }

    .glassmorphism {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .drawing-container {
        aspect-ratio: 4/3;
        overflow: hidden;
        position: relative;
    }

    .drawing-container img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: contain;
        transition: transform 0.3s ease;
    }

    .drawing-container:hover img {
        transform: scale(1.02);
    }

    .progress-bar {
        height: 4px;
        background: #e5e7eb;
        border-radius: 2px;
        overflow: hidden;
    }

    .progress-bar-fill {
        height: 100%;
        background: #3b82f6;
        transition: width 0.3s ease;
    }

    input[type="number"]::-webkit-inner-spin-button,
    input[type="number"]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    .spinner {
        animation: spin 1s linear infinite;
        opacity: 0;
        transition: opacity 0.2s;
    }
    .spinner.show {
        opacity: 1;
    }
</style>

<h1 class="text-3xl font-semibold text-gray-900 mb-6">Assitant d'évaluation</h1>

    <!-- Barre de progression -->
    <div class="mb-8">
        <div class="flex justify-between items-center mb-2">
            <span class="text-sm font-medium text-gray-600">Progression</span>
            <span class="text-sm font-medium text-gray-600" id="progressText">1/4</span>
        </div>
        <div class="progress-bar">
            <div class="progress-bar-fill" style="width: 25%"></div>
        </div>
    </div>

    <div class="grid lg:grid-cols-5 gap-8">
        <!-- Zone principale -->
        <div class="lg:col-span-3 space-y-6">
            <div class="bg-white rounded-2xl shadow-lg p-6 drawing-container">
                <img id="currentImage" alt="Dessin à évaluer" class="rounded-xl image-transition">
            </div>
            
            <div class="flex justify-between px-2">
                <button id="prevBtn" class="group flex items-center space-x-2 text-gray-600 hover:text-gray-900 transition-colors">
                    <svg class="w-5 h-5 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    <span>Précédent</span>
                </button>
                <button id="nextBtn" class="group flex items-center space-x-2 text-gray-600 hover:text-gray-900 transition-colors">
                    <span>Suivant</span>
                    <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Zone d'évaluation -->
        <div class="lg:col-span-2">
            <div class="glassmorphism rounded-2xl p-6 space-y-8 sticky top-8">
                <div class="flex justify-between items-start">
                    <div>
                        <h2 id="drawingName" class="text-2xl font-semibold text-gray-900 mb-1"></h2>
                        <p class="text-sm text-gray-500" id="drawingIndex">Dessin 1 sur 4</p>
                    </div>
                    <!-- Indicateur de sauvegarde -->
                    <div class="spinner" id="autoSaveSpinner">
                        <svg class="w-5 h-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">Note (/20)</label>
                    <div class="relative">
                        <input type="number" id="score" name="score" min="0" max="20" 
                            class="block w-full px-4 py-3 rounded-lg bg-white border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-colors text-lg font-medium" 
                            value="0">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">Commentaire</label>
                    <textarea id="comment" name="comment" rows="6" 
                        class="block w-full px-4 py-3 rounded-lg bg-white border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-colors resize-none"></textarea>
                </div>

                <div class="pt-4">
                    <button id="saveBtn" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg transition-colors flex items-center justify-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Enregistrer et continuer</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

<!-- Script -->
<script>
    // Configuration des dessins
    const drawings = <?php echo json_encode([
        [
            'id' => 1,
            'name' => "Portrait au crayon",
            'image' => "https://images.unsplash.com/photo-1579783902614-a3fb3927b6a5?w=800&h=600&fit=crop"
        ],
        [
            'id' => 2,
            'name' => "Étude nature morte",
            'image' => "https://images.unsplash.com/photo-1513364776144-60967b0f800f?w=800&h=600&fit=crop"
        ],
        [
            'id' => 3,
            'name' => "Paysage urbain",
            'image' => "https://images.unsplash.com/photo-1611149916119-c6c16eb89f89?w=800&h=600&fit=crop"
        ],
        [
            'id' => 4,
            'name' => "Esquisse d'architecture",
            'image' => "https://images.unsplash.com/photo-1544298621-35a764866ff0?w=800&h=600&fit=crop"
        ],
        [
            'id' => 5,
            'name' => "Paysage urbain",
            'image' => "https://images.unsplash.com/photo-1611149916119-c6c16eb89f89?w=800&h=600&fit=crop"
        ],
        [
            'id' => 6,
            'name' => "Paysage urbain",
            'image' => "https://images.unsplash.com/photo-1611149916119-c6c16eb89f89?w=800&h=600&fit=crop"
        ],
        [
            'id' => 7,
            'name' => "Paysage urbain",
            'image' => "https://images.unsplash.com/photo-1611149916119-c6c16eb89f89?w=800&h=600&fit=crop"
        ],
        [
            'id' => 8,
            'name' => "Paysage urbain",
            'image' => "https://images.unsplash.com/photo-1611149916119-c6c16eb89f89?w=800&h=600&fit=crop"
        ]
    ]); ?>;

    let currentIndex = 0;
    const evaluations = new Map();
    let autoSaveTimeout = null;

    function updateProgressBar() {
        const progress = ((currentIndex + 1) / drawings.length) * 100;
        document.querySelector('.progress-bar-fill').style.width = `${progress}%`;
        document.getElementById('progressText').textContent = `${currentIndex + 1}/${drawings.length}`;
        document.getElementById('drawingIndex').textContent = `Dessin ${currentIndex + 1} sur ${drawings.length}`;
    }

    function showAutoSaveSpinner() {
        const spinner = document.getElementById('autoSaveSpinner');
        spinner.classList.add('show');
    }

    function hideAutoSaveSpinner() {
        const spinner = document.getElementById('autoSaveSpinner');
        spinner.classList.remove('show');
    }

    async function saveCurrentEvaluation(moveToNext = false) {
        showAutoSaveSpinner();

        const evaluation = {
            drawingId: drawings[currentIndex].id,
            score: document.getElementById('score').value,
            comment: document.getElementById('comment').value
        };

        try {
            // Simuler une sauvegarde asynchrone (à remplacer par votre appel AJAX)
            await new Promise(resolve => setTimeout(resolve, 800));
            
            // Exemple d'appel AJAX (à décommenter et adapter)
            /*
            await fetch('save_evaluation.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(evaluation)
            });
            */

            evaluations.set(drawings[currentIndex].id, evaluation);
            
            if (moveToNext && currentIndex < drawings.length - 1) {
                currentIndex++;
                updateDrawing();
            }
        } catch (error) {
            console.error('Erreur lors de la sauvegarde:', error);
            // Gérer l'erreur (afficher un message à l'utilisateur, etc.)
        } finally {
            hideAutoSaveSpinner();
        }
    }

    function updateDrawing() {
        const drawing = drawings[currentIndex];
        
        const img = document.getElementById('currentImage');
        img.classList.add('image-enter');
        
        setTimeout(() => {
            img.src = drawing.image;
            img.alt = drawing.name;
            document.getElementById('drawingName').textContent = drawing.name;
            
            const evaluation = evaluations.get(drawing.id) || { score: 0, comment: '' };
            document.getElementById('score').value = evaluation.score;
            document.getElementById('comment').value = evaluation.comment;
            
            img.classList.remove('image-enter');
            updateProgressBar();
        }, 300);

        document.getElementById('prevBtn').disabled = currentIndex === 0;
        document.getElementById('nextBtn').disabled = currentIndex === drawings.length - 1;
    }

    // Event Listeners
    document.getElementById('prevBtn').addEventListener('click', () => {
        if (currentIndex > 0) {
            saveCurrentEvaluation();
            currentIndex--;
            updateDrawing();
        }
    });

    document.getElementById('nextBtn').addEventListener('click', () => {
        if (currentIndex < drawings.length - 1) {
            saveCurrentEvaluation();
            currentIndex++;
            updateDrawing();
        }
    });

    document.getElementById('saveBtn').addEventListener('click', () => {
        saveCurrentEvaluation(true);
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft' && currentIndex > 0) {
            saveCurrentEvaluation();
            currentIndex--;
            updateDrawing();
        } else if (e.key === 'ArrowRight' && currentIndex < drawings.length - 1) {
            saveCurrentEvaluation();
            currentIndex++;
            updateDrawing();
        }
    });

    function triggerAutoSave() {
        if (autoSaveTimeout) {
            clearTimeout(autoSaveTimeout);
        }
        autoSaveTimeout = setTimeout(() => {
            saveCurrentEvaluation();
        }, 1000);
    }

    ['score', 'comment'].forEach(id => {
        const element = document.getElementById(id);
        element.addEventListener('change', triggerAutoSave);
        element.addEventListener('input', triggerAutoSave);
    });

    // Initialisation
    updateDrawing();
</script>