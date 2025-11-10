<?php
// includes/admin/memberGestion.php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/DrawingContestQueries.php';

try {
    $queries = new DrawingContestQueries();
    // On va d'abord avoir besoin d'ajouter une méthode dans DrawingContestQueries.php :

    $users = $queries->getAllUsersWithDetails();
} catch (Exception $e) {
    die("Erreur lors de la récupération des données : " . $e->getMessage());
}
?>

<div class="p-6 bg-white rounded-lg shadow-lg">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Gestion des Membres</h2>

        <!-- Filtres -->
        <div class="flex gap-4">
            <input type="text"
                   id="searchInput"
                   placeholder="Rechercher..."
                   class="px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">

            <select id="roleFilter"
                    class="px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Tous les rôles</option>
                <option value="Membre">Membre</option>
                <option value="Président">Président</option>
                <option value="Directeur">Directeur</option>
                <option value="Administrateur">Administrateur</option>
                <option value="Compétiteur">Compétiteur</option>
                <option value="Évaluateur">Évaluateur</option>
            </select>

            <select id="clubFilter"
                    class="px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Tous les clubs</option>
                <?php
                $clubs = array_unique(array_column($users, 'nomClub'));
                foreach($clubs as $club) {
                    if($club) {
                        echo "<option value='" . htmlspecialchars($club) . "'>" . htmlspecialchars($club) . "</option>";
                    }
                }
                ?>
            </select>
            <button id="openAddClubBtn"
            class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg shadow transition-colors duration-200" onclick="window.location.href='?section=addmember'">
            + Ajouter un membre
        </button>
        </div>
    </div>

    <!-- Tableau des membres -->
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white rounded-lg overflow-hidden">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Nom</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Club</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Rôle</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Date de naissance</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Contact</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Actions</th>
                </tr>
            </thead>
            <tbody id="membersTableBody" class="divide-y divide-gray-200">
                <?php foreach ($users as $user): ?>
                    <tr class="hover:bg-gray-50 transition-colors duration-150">
                        <td class="px-6 py-4 text-sm text-gray-900">
                            #<?= htmlspecialchars($user['numUtilisateur']) ?>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-900">
                                <?= htmlspecialchars($user['nom']) . ' ' . htmlspecialchars($user['prenom']) ?>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                <?= $user['nomClub'] ? htmlspecialchars($user['nomClub']) : '<span class="text-gray-400 italic">Non assigné</span>' ?>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs font-medium rounded-full
                                <?php
                                    switch($user['role']) {
                                        case 'Administrateur':
                                            echo 'bg-red-100 text-red-800';
                                            break;
                                        case 'Président':
                                            echo 'bg-purple-100 text-purple-800';
                                            break;
                                        case 'Directeur':
                                            echo 'bg-yellow-100 text-yellow-800';
                                            break;
                                        case 'Compétiteur':
                                            echo 'bg-green-100 text-green-800';
                                            break;
                                        case 'Évaluateur':
                                            echo 'bg-blue-100 text-blue-800';
                                            break;
                                        default:
                                            echo 'bg-gray-100 text-gray-800';
                                    }
                                ?>">
                                <?= htmlspecialchars($user['role']) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">
                            <?php if ($user['dateNaissance']): ?>
                                <?= htmlspecialchars(date('d/m/Y', strtotime($user['dateNaissance']))) ?>
                            <?php else: ?>
                                <span class="text-gray-400 italic">Non renseigné</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm">
                                <div class="text-gray-900">
                                    <?php if ($user['adresse']): ?>
                                        <?= htmlspecialchars($user['adresse']) ?>
                                    <?php else: ?>
                                        <span class="text-gray-400 italic">Non renseigné</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right text-sm">
                            <button class="text-blue-600 hover:text-blue-800 mr-3" title="Modifier">
                                <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const roleFilter = document.getElementById('roleFilter');
    const clubFilter = document.getElementById('clubFilter');
    const tbody = document.getElementById('membersTableBody');
    const allRows = Array.from(tbody.getElementsByTagName('tr'));

    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        const selectedRole = roleFilter.value;
        const selectedClub = clubFilter.value;

        allRows.forEach(row => {
            const name = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
            const role = row.querySelector('td:nth-child(4)').textContent.trim();
            const club = row.querySelector('td:nth-child(3)').textContent.trim();

            const matchesSearch = name.includes(searchTerm);
            const matchesRole = !selectedRole || role === selectedRole;
            const matchesClub = !selectedClub || club === selectedClub;

            row.style.display = (matchesSearch && matchesRole && matchesClub) ? '' : 'none';
        });
    }

    searchInput.addEventListener('input', filterTable);
    roleFilter.addEventListener('change', filterTable);
    clubFilter.addEventListener('change', filterTable);
});
</script>