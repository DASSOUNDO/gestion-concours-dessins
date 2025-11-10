<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/DrawingContestQueries.php';

try {
    $queries = new DrawingContestQueries();
    
    // Fetch distinct years from evaluated drawings
    $years = $queries->getDistinctEvaluatedYears();
    $year = isset($_GET['year']) ? $_GET['year'] : null;
    
    if (empty($years)) {
        $years = [];  // Ensure $years is at least an empty array
    }
    
} catch (Exception $e) {
    die("Error retrieving data: " . $e->getMessage());
}
?>

<div class="p-6 bg-white rounded-lg shadow-lg w-full mx-auto mt-10" id="evaluated-drawings-year">
    <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Dessins Évalués par Année</h2>

    <!-- Buttons for years -->
    <div class="flex flex-wrap justify-center gap-4 mb-8">
        <?php foreach ($years as $row): ?>
            <button 
                type="button" 
                class="year-btn px-6 py-2 bg-white border-2 border-indigo-500 text-indigo-500 rounded-lg transition-all duration-200 hover:bg-indigo-500 hover:text-white hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-opacity-50 <?= ($year == $row['year']) ? 'bg-indigo-500 text-white' : '' ?>"
                data-year="<?= htmlspecialchars($row['year']) ?>"
                onclick="window.location.href='#evaluated-drawings-table'"
                >
                
                <?= htmlspecialchars($row['year']) ?>
            </button>
        <?php endforeach; ?>
    </div>

    <!-- Loading indicator -->
    <div id="loading" class="hidden">
        <div class="flex justify-center items-center mb-8">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-500"></div>
        </div>
    </div>

    <!-- Table container -->
    <div id="evaluated-drawings-table" class="overflow-x-auto">
        <?php if ($year === null): ?>
            <p class="text-center text-gray-600">Veuillez sélectionner une année pour voir les dessins évalués.</p>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tableContainer = document.getElementById('evaluated-drawings-table');
    const loadingIndicator = document.getElementById('loading');
    let activeButton = null;

    // Function to render the evaluated drawings table
    function renderEvaluatedDrawingsTable(drawings) {
        if (drawings.length === 0) {
            return `<p class="text-center text-gray-600">Aucun dessin évalué trouvé pour cette année.</p>`;
        }

        return `
            <table class="min-w-full bg-white rounded-lg overflow-hidden">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Numéro de Dessin</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Note</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Nom du Compétiteur</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Thème du Concours</th>
                    </tr>
                </thead>
                <tbody>
                    ${drawings.map(drawing => `
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                            <td class="px-6 py-4">${drawing.numDessin}</td>
                            <td class="px-6 py-4">${drawing.note}</td>
                            <td class="px-6 py-4">${drawing.CompetiteurNom}</td>
                            <td class="px-6 py-4">${drawing.ConcoursTheme}</td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
        `;
    }

    // Function to fetch evaluated drawings data
    async function fetchEvaluatedDrawings(year) {
        loadingIndicator.classList.remove('hidden');
        tableContainer.innerHTML = '';

        try {
            const response = await fetch(`getEvaluatedDrawingsByYear.php?year=${year}`);
            const drawings = await response.json();
            tableContainer.innerHTML = renderEvaluatedDrawingsTable(drawings);
        } catch (error) {
            tableContainer.innerHTML = `<p class="text-center text-red-500">Une erreur est survenue lors du chargement des données.</p>`;
        } finally {
            loadingIndicator.classList.add('hidden');
        }
    }

    // Add click event listeners to year buttons
    document.querySelectorAll('.year-btn').forEach(button => {
        button.addEventListener('click', function() {
            if (activeButton) {
                activeButton.classList.remove('bg-indigo-500', 'text-white');
                activeButton.classList.add('bg-white', 'text-indigo-500');
            }
            
            this.classList.remove('bg-white', 'text-indigo-500');
            this.classList.add('bg-indigo-500', 'text-white');
            activeButton = this;

            const year = this.dataset.year;
            fetchEvaluatedDrawings(year);
        });
    });
});
</script>