<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/DrawingContestQueries.php';

try {
    $queries = new DrawingContestQueries();
    $clubs = $queries->getClubsWithDirectors();
} catch (Exception $e) {
    die("Erreur lors de la récupération des données : " . $e->getMessage());
}
?>

<div class="p-6 bg-white rounded-lg shadow-lg">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Gestion des Clubs</h2>
        <button id="openAddClubBtn"
            class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg shadow transition-colors duration-200" onclick="window.location.href='?section=addclub'">
            + Ajouter un Club
        </button>
    </div>

    <!-- Tableau des clubs -->
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded-lg overflow-hidden">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">
                        ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">
                        Club</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">
                        Directeur(s)</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">
                        Membres</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">
                        Localisation</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">
                        Contact</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php if (empty($clubs)): ?>
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                            Aucun club trouvé dans la base de données
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($clubs as $club): ?>
                        <tr class="hover:bg-gray-50 transition-colors duration-150"
                            data-club-id="<?= htmlspecialchars($club['numClub']) ?>">
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">
                                    #<?= htmlspecialchars($club['numClub']) ?>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-900"><?= htmlspecialchars($club['nomClub']) ?></div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">
                                    <?= $club['directeurs'] ? htmlspecialchars($club['directeurs']) : '<span class="text-gray-400 italic">Non assigné</span>' ?>
                                </div>
                            </td>
                            <td class="px-6 py-4">
    <div class="text-sm text-gray-900">
        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs font-medium whitespace-nowrap">
            <?= htmlspecialchars($club['nombreMembres']) ?> membres
        </span>
    </div>
</td>
                            <td class="px-6 py-4">
                                <div class="text-sm">
                                    <div class="text-gray-900"><?= htmlspecialchars($club['ville']) ?></div>
                                    <div class="text-gray-500 text-xs">
                                        <?= htmlspecialchars($club['departement']) ?> - <?= htmlspecialchars($club['region']) ?>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">
                                    <a href="tel:<?= htmlspecialchars($club['numTelephone']) ?>" class="hover:text-blue-600">
                                        <?= htmlspecialchars($club['numTelephone']) ?>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>


<!-- Script pour la gestion des actions -->
<script>
    document.addEventListener('DOMContentLoaded', function () {

        document.querySelectorAll('button[title="Modifier"]').forEach(button => {
            button.addEventListener('click', function () {
                const clubId = this.closest('tr').dataset.clubId;
                EditClubModal.open(clubId);
            });
        });
    });
</script>