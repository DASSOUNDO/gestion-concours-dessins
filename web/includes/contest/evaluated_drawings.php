<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/DrawingContestQueries.php';

try {
    $queries = new DrawingContestQueries();
    
    // Récupération des filtres avec paramètres de section
    $filters = [
        'year' => $_GET['year'] ?? null,
        'min_note' => $_GET['min_note'] ?? null,
        'competitor' => $_GET['competitor'] ?? null,
        'evaluator' => $_GET['evaluator'] ?? null,
        'contest_theme' => $_GET['contest_theme'] ?? null,
        'sort' => $_GET['sort'] ?? 'contest_number_desc',
        'section' => $_GET['section'] ?? '',
        'subsection' => $_GET['subsection'] ?? ''
    ];

    // Données pour les filtres
    $years = $queries->getDistinctContestYearsWithEvaluations();
    $contests = $queries->getAllContestsWithDetails();
    $evaluators = $queries->getAllEvaluatorsWithDetails();

    // Récupération des dessins
    $drawings = $queries->getEvaluatedDrawingsReport($filters);

} catch (Exception $e) {
    die("Erreur : " . $e->getMessage());
}
?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Dessins Évalués</h1>

    <!-- Filtres -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <form id="filtersForm" class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-4">
            <!-- Paramètres cachés pour la section -->
            <input type="hidden" name="section" value="<?= htmlspecialchars($filters['section']) ?>">
            <input type="hidden" name="subsection" value="<?= htmlspecialchars($filters['subsection']) ?>">

            <!-- Année -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Année</label>
                <select name="year" class="w-full border rounded-md p-2">
                    <option value="">Toutes</option>
                    <?php foreach ($years as $year): ?>
                        <option value="<?= $year['year'] ?>" <?= ($filters['year'] == $year['year']) ? 'selected' : '' ?>>
                            <?= $year['year'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Note minimale -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Note minimale</label>
                <input type="number" name="min_note" min="0" max="20" step="0.5" 
                    value="<?= $filters['min_note'] ?>" 
                    class="w-full border rounded-md p-2">
            </div>

            <!-- Compétiteur -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Compétiteur</label>
                <input type="text" name="competitor" value="<?= $filters['competitor'] ?>" 
                    class="w-full border rounded-md p-2" 
                    placeholder="Nom du compétiteur">
            </div>

            <!-- Thème du concours -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Thème du concours</label>
                <select name="contest_theme" class="w-full border rounded-md p-2">
                    <option value="">Tous</option>
                    <?php foreach ($contests as $contest): ?>
                        <option value="<?= $contest['theme'] ?>" <?= ($filters['contest_theme'] == $contest['theme']) ? 'selected' : '' ?>>
                            <?= $contest['theme'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Évaluateur -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Évaluateur</label>
                <select name="evaluator" class="w-full border rounded-md p-2">
                    <option value="">Tous</option>
                    <?php foreach ($evaluators as $evaluator): ?>
                        <option value="<?= $evaluator['id'] ?>" <?= ($filters['evaluator'] == $evaluator['id']) ? 'selected' : '' ?>>
                            <?= $evaluator['name'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Tri -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Trier par</label>
                <select name="sort" class="w-full border rounded-md p-2">
                    <option value="contest_number_desc" <?= ($filters['sort'] == 'contest_number_desc') ? 'selected' : '' ?>>Concours (Récent)</option>
                    <option value="contest_number_asc" <?= ($filters['sort'] == 'contest_number_asc') ? 'selected' : '' ?>>Concours (Ancien)</option>
                    <option value="note_desc" <?= ($filters['sort'] == 'note_desc') ? 'selected' : '' ?>>Note (Haute)</option>
                    <option value="note_asc" <?= ($filters['sort'] == 'note_asc') ? 'selected' : '' ?>>Note (Basse)</option>
                </select>
            </div>
        </form>
    </div>

    <!-- Résultats -->
    <div id="results-container">
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Concours</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Compétiteur</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dessin</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Évaluation</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Évaluateur</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($drawings as $drawing): ?>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">#<?= $drawing['contest_number'] ?></div>
                            <div class="text-sm text-gray-500"><?= $drawing['contest_year'] ?></div>
                            <div class="text-sm text-gray-900"><?= $drawing['contest_description'] ?></div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900"><?= $drawing['competitor_name'] ?></div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">#<?= $drawing['drawing_number'] ?></div>
                            <div class="text-sm text-gray-500 italic max-w-xs"><?= $drawing['drawing_comment'] ?></div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900"><?= $drawing['evaluation_note'] ?>/20</div>
                            <div class="text-sm text-gray-500 italic max-w-xs"><?= $drawing['evaluation_comment'] ?></div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900"><?= $drawing['evaluator_name'] ?></div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <?php if (empty($drawings)): ?>
            <div class="p-6 text-center text-gray-500">
                Aucun dessin évalué trouvé avec ces critères
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('filtersForm');
    const resultsContainer = document.getElementById('results-container');

    form.addEventListener('change', async function() {
        try {
            const formData = new FormData(form);
            const urlParams = new URLSearchParams();

            // Conserver tous les paramètres existants
            for (const [key, value] of new URLSearchParams(window.location.search)) {
                urlParams.set(key, value);
            }

            // Mettre à jour avec les nouveaux filtres
            formData.forEach((value, key) => {
                if (value) urlParams.set(key, value);
                else urlParams.delete(key);
            });

            // Mise à jour de l'URL sans rechargement
            window.history.replaceState({}, '', `?${urlParams.toString()}`);

            // Afficher le loader
            resultsContainer.innerHTML = `
                <div class="p-8 text-center">
                    <div class="inline-block animate-spin rounded-full h-8 w-8 border-4 border-indigo-500 border-t-transparent"></div>
                </div>
            `;

            // Requête AJAX
            const response = await fetch(window.location.href);
            const html = await response.text();
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            
            // Mettre à jour seulement les résultats
            const newContent = doc.getElementById('results-container').innerHTML;
            resultsContainer.innerHTML = newContent;

        } catch (error) {
            console.error('Error:', error);
            resultsContainer.innerHTML = `
                <div class="p-4 bg-red-50 text-red-600">
                    Erreur de chargement : ${error.message}
                </div>
            `;
        }
    });
});
</script>