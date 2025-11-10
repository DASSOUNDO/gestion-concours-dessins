<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/DrawingContestQueries.php';

try {
    $queries = new DrawingContestQueries();
    
    // Initialisation des variables
    $years = $queries->getDistinctContestYears();
    $year = isset($_GET['year']) ? $_GET['year'] : null;
    
    if (empty($years)) {
        $years = [];  // Assure que $years est au moins un tableau vide
    }
    
} catch (Exception $e) {
    die("Erreur lors de la récupération des données : " . $e->getMessage());
}
?>

<div class="p-6 bg-white rounded-lg shadow-lg w-full mx-auto mt-10" id="competiteur-annee">
    <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Compétiteurs par Année de Concours</h2>

    <!-- Buttons for years -->
    <div class="flex flex-wrap justify-center gap-4 mb-8">
        <?php foreach ($years as $row): ?>
            <button 
                type="button" 
                class="year-btn px-6 py-2 bg-white border-2 border-indigo-500 text-indigo-500 rounded-lg transition-all duration-200 hover:bg-indigo-500 hover:text-white hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-opacity-50 <?= ($year == $row['year']) ? 'bg-indigo-500 text-white' : '' ?>"
                data-year="<?= htmlspecialchars($row['year']) ?>">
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
    <div id="competitors-table" class="overflow-x-auto">
        <?php if ($year === null): ?>
            <p class="text-center text-gray-600">Veuillez sélectionner une année pour voir les compétiteurs.</p>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tableContainer = document.getElementById('competitors-table');
    const loadingIndicator = document.getElementById('loading');
    let activeButton = null;

    // Function to render the competitors table
    function renderCompetitorsTable(competitors) {
        if (competitors.length === 0) {
            return `<p class="text-center text-gray-600">Aucun compétiteur trouvé pour cette année.</p>`;
        }

        return `
            <table class="min-w-full bg-white rounded-lg overflow-hidden">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Nom</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Adresse</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Âge</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Thème du Concours</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Date Début</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Date Fin</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Club</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Département</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Région</th>
                    </tr>
                </thead>
                <tbody>
                    ${competitors.map(competitor => `
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                            <td class="px-6 py-4">${competitor.CompetiteurNom}</td>
                            <td class="px-6 py-4">${competitor.CompetiteurAdresse}</td>
                            <td class="px-6 py-4">${competitor.Age}</td>
                            <td class="px-6 py-4">${competitor.ConcoursTheme}</td>
                            <td class="px-6 py-4">${new Date(competitor.ConcoursDateDebut).toLocaleDateString('fr-FR')}</td>
                            <td class="px-6 py-4">${new Date(competitor.ConcoursDateFin).toLocaleDateString('fr-FR')}</td>
                            <td class="px-6 py-4">${competitor.ClubNom}</td>
                            <td class="px-6 py-4">${competitor.ClubDepartement}</td>
                            <td class="px-6 py-4">${competitor.ClubRegion}</td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
        `;
    }

    // Function to fetch competitors data
    async function fetchCompetitors(year) {
        loadingIndicator.classList.remove('hidden');
        tableContainer.innerHTML = '';

        try {
            const response = await fetch(`get_competitors.php?year=${year}`);
            const competitors = await response.json();
            tableContainer.innerHTML = renderCompetitorsTable(competitors);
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
            fetchCompetitors(year);
        });
    });
});
</script>