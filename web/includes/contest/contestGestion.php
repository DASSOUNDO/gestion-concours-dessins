<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/DrawingContestQueries.php';

$activeSubSection = $_GET['subsection'] ?? '';


try {
    $queries = new DrawingContestQueries();

    $contests = $queries->getAllContestsWithDetails();
} catch (Exception $e) {
    die("Erreur lors de la récupération des données : " . $e->getMessage());
}
?>
<div class="px-4 py-6 sm:px-0">

<?php include __DIR__ . '/../contest/contestQuickAction.php'; ?>
<?php if(empty($activeSubSection)) : ?>
<div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg p-6 text-center w-full gap-4    ">
    <div class="max-w-full mx-auto">
        <h1 class="text-3xl font-bold mb-4">Bienvenue dans la gestion des concours</h1>
        <p class="text-gray-600">Utilisez les filtres ci-dessous pour rechercher et gérer les concours.</p>
    </div>
</div>
<?php endif; ?>
</div>



<?php if($activeSubSection == 'gestion-concours') : ?>
<div>
<div class="p-6 bg-white rounded-lg shadow-lg w-full max-w-full">
    
    <div class="flex justify-between items-center mb-6 w-full" id="gestion-concours">

        <!-- Filtres -->
        <div class="flex gap-4">
            <input type="text"
                   id="searchInput"
                   placeholder="Rechercher un thème..."
                   class="px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">

            <select id="stateFilter"
                    class="px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Tous les états</option>
                <option value="pas commencé">Pas commencé</option>
                <option value="en cours">En cours</option>
                <option value="terminé">Terminé</option>
                <option value="résultat">Résultat</option>
                <option value="évalué">Évalué</option>
            </select>

            <select id="seasonFilter"
                    class="px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Toutes les saisons</option>
                <?php
                $seasons = array_unique(array_column($contests, 'saison'));
                foreach ($seasons as $season) {
                    if ($season) {
                        echo "<option value='" . htmlspecialchars($season) . "'>" . htmlspecialchars($season) . "</option>";
                    }
                }
                ?>
            </select>
            <button id="openAddClubBtn"
                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg shadow transition-colors duration-200">
                + Ajouter un Concours
            </button>
        </div>
    </div>
    

    <!-- Tableau des concours -->
    <div class="overflow-x-auto !w-full">
        <table class="min-w-full w-full bg-white rounded-lg overflow-hidden table-fixed !w-full">
            <thead class="bg-gray-100">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">ID</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Thème</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">État</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Dates</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Saison</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Statistiques</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Actions</th>
            </tr>
            </thead>
            <tbody id="contestsTableBody" class="divide-y divide-gray-200 w-full">
            <?php foreach ($contests as $contest): ?>
                <tr class="hover:bg-gray-50 transition-colors duration-150">
                    <td class="px-6 py-4 text-sm text-gray-900">
                        #<?= htmlspecialchars($contest['numConcours']) ?>
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-medium text-gray-900">
                            <?= htmlspecialchars($contest['theme']) ?>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs font-medium rounded-full
                                <?php
                                switch ($contest['etat']) {
                                    case 'pas commencé':
                                        echo 'bg-gray-100 text-gray-800';
                                        break;
                                    case 'en cours':
                                        echo 'bg-green-100 text-green-800';
                                        break;
                                    case 'terminé':
                                        echo 'bg-blue-100 text-blue-800';
                                        break;
                                    case 'résultat':
                                        echo 'bg-yellow-100 text-yellow-800';
                                        break;
                                    case 'évalué':
                                        echo 'bg-purple-100 text-purple-800';
                                        break;
                                }
                                ?>">
                                <?= htmlspecialchars($contest['etat']) ?>
                            </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm text-gray-900">
                            Du <?= htmlspecialchars(date('d/m/Y', strtotime($contest['dateDebut']))) ?>
                            <br>
                            Au <?= htmlspecialchars(date('d/m/Y', strtotime($contest['dateFin']))) ?>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm text-gray-900">
                            <?= htmlspecialchars($contest['saison']) ?>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm space-y-1">
                            <div class="bg-blue-50 text-blue-700 px-2 py-1 rounded">
                                <?= htmlspecialchars($contest['nombreParticipants']) ?> participants
                            </div>
                            <div class="bg-green-50 text-green-700 px-2 py-1 rounded">
                                <?= htmlspecialchars($contest['nombreDessins']) ?> dessins
                            </div>
                            <?php if ($contest['moyenneNotes']): ?>
                                <div class="bg-yellow-50 text-yellow-700 px-2 py-1 rounded">
                                    Note moyenne: <?= number_format($contest['moyenneNotes'], 2) ?>/20
                                </div>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-right text-sm">
                        <button class="text-blue-600 hover:text-blue-800 mr-3" title="Modifier">
                            <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </button>
                        <button class="text-blue-600 hover:text-blue-800" title="Voir les détails">
                            <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    
</div>
<?php endif; ?>
<?php if($activeSubSection =='competiteur-annee') : ?>
    <?php include __DIR__ . '/../contest/contestDashboard.php'; ?>
<?php endif; ?>

<?php if($activeSubSection =='evaluation-dessin-annee') : ?>
    <?php include __DIR__ . '/../contest/evaluationDashboard.php'; ?>
<?php endif; ?>

<?php if($activeSubSection =='all-drawings') : ?>
    <?php include __DIR__ . '/../contest/evaluated_drawings.php'; ?>
<?php endif; ?>

<?php if($activeSubSection =='all-contests-competitors') : ?>
    <?php include __DIR__ . '/../contest/competitors_all_contests.php'; ?>
<?php endif; ?>

<?php if($activeSubSection =='top-region') : ?>
    <?php include __DIR__ . '/../contest/top_region.php'; ?>
<?php endif; ?>

<?php if($activeSubSection =='top-artists') : ?>
    <?php include __DIR__ . '/../contest/top_artists.php'; ?>
<?php endif; ?>

<?php if($activeSubSection =='top-competitors') : ?>
    <?php include __DIR__ . '/../contest/top_competitors.php'; ?>
<?php endif; ?>

<?php if($activeSubSection =='club-contests') : ?>
    <?php include __DIR__ . '/../contest/club_contests.php'; ?>
<?php endif; ?>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('searchInput');
        const stateFilter = document.getElementById('stateFilter');
        const seasonFilter = document.getElementById('seasonFilter');
        const tbody = document.getElementById('contestsTableBody');
        const allRows = Array.from(tbody.getElementsByTagName('tr'));

        function filterTable() {
            const searchTerm = searchInput.value.toLowerCase();
            const selectedState = stateFilter.value;
            const selectedSeason = seasonFilter.value;

            allRows.forEach(row => {
                const theme = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                const state = row.querySelector('td:nth-child(3)').textContent.trim();
                const season = row.querySelector('td:nth-child(5)').textContent.trim();

                const matchesSearch = theme.includes(searchTerm);
                const matchesState = !selectedState || state === selectedState;
                const matchesSeason = !selectedSeason || season === selectedSeason;

                row.style.display = (matchesSearch && matchesState && matchesSeason) ? '' : 'none';
            });
        }

        searchInput.addEventListener('input', filterTable);
        stateFilter.addEventListener('change', filterTable);
        seasonFilter.addEventListener('change', filterTable);
    });
</script>