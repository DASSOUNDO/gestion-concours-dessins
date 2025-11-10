<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/DrawingContestQueries.php';

try {
    $queries = new DrawingContestQueries();
    $competitors = $queries->getCompetitorsInAllContests();
    $totalContests = $queries->getTotalContestsCount();
    
} catch (Exception $e) {
    die("Erreur : " . $e->getMessage());
}
?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Compétiteurs omniprésents</h1>
    
    <div class="mb-4 bg-blue-50 p-4 rounded-lg">
        <p class="text-sm text-blue-800">
            Affichage des compétiteurs ayant participé à l'ensemble des 
            <span class="font-bold"><?= $totalContests ?></span> concours organisés
        </p>
    </div>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nom</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Prénom</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Âge</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Concours participés</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php if (empty($competitors)): ?>
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                            Aucun compétiteur n'a participé à tous les concours
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($competitors as $competitor): ?>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4"><?= htmlspecialchars($competitor['nom']) ?></td>
                        <td class="px-6 py-4"><?= htmlspecialchars($competitor['prenom']) ?></td>
                        <td class="px-6 py-4"><?= $competitor['age'] ?> ans</td>
                        <td class="px-6 py-4 text-blue-600 font-medium"><?= $totalContests ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const table = document.querySelector('table');
    if (table) {
        table.querySelectorAll('th').forEach((th, index) => {
            th.addEventListener('click', () => {
                const tbody = table.querySelector('tbody');
                const rows = Array.from(tbody.querySelectorAll('tr'));
                const isAsc = th.classList.toggle('asc');
                
                rows.sort((a, b) => {
                    const aVal = a.children[index].textContent;
                    const bVal = b.children[index].textContent;
                    
                    if (index === 2) { // Tri numérique pour l'âge
                        return isAsc ? aVal - bVal : bVal - aVal;
                    }
                    return isAsc ? 
                        aVal.localeCompare(bVal) : 
                        bVal.localeCompare(aVal);
                });
                
                rows.forEach(row => tbody.appendChild(row));
            });
        });
    }
});
</script>