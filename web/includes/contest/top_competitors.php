<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/DrawingContestQueries.php';

try {
    $queries = new DrawingContestQueries();
    $competitors = $queries->getTopCompetitorsInActiveClubs();
    $totalClubs = $queries->getClubsCount();
    
} catch (Exception $e) {
    die("Erreur : " . $e->getMessage());
}
?>

    <!-- En-tête -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Palmarès des champions</h1>
    </div>

    <!-- Section des critères -->
    <div class="mb-8">
    <div class="text-sm p-6 rounded-xl bg-gradient-to-br from-indigo-50 to-blue-50 border border-indigo-100">
        <!-- En-tête -->
        <div class="flex items-center text-indigo-800 font-medium mb-4">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
            </svg>
            Critères d'excellence
        </div>

        <!-- Description -->
        <p class="text-indigo-700 mb-4">
            Cette liste combine excellence individuelle et performance collective
        </p>

        <!-- Cartes avec séparateur -->
        <div class="grid grid-cols-1 md:grid-cols-[1fr,auto,1fr] gap-4 items-center">
            <!-- Carte Individu -->
            <div class="bg-white p-4 rounded-lg shadow-sm border border-indigo-50 transition-all duration-300 hover:shadow-md hover:border-indigo-200">
                <div class="flex items-center text-indigo-700 font-medium mb-3">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    Performance Individuelle
                </div>
                <ul class="space-y-2 text-gray-600">
                    <li class="flex items-start">
                        <div class="flex-shrink-0 w-4 h-4 mt-1">
                            <div class="w-1.5 h-1.5 bg-indigo-400 rounded-full"></div>
                        </div>
                        <span class="ml-2">Classé 1<sup class="text-xs">er</sup> dans un concours</span>
                    </li>
                    <li class="flex items-start">
                        <div class="flex-shrink-0 w-4 h-4 mt-1">
                            <div class="w-1.5 h-1.5 bg-indigo-400 rounded-full"></div>
                        </div>
                        <span class="ml-2">Note moyenne supérieure à 16/20</span>
                    </li>
                </ul>
            </div>

            <!-- Séparateur élégant -->
            <div class="hidden md:flex flex-col items-center justify-center">
                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-indigo-100 to-blue-50 border border-indigo-200 flex items-center justify-center shadow-sm">
                    <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center transform transition-transform group-hover:rotate-90 duration-300">
                        <span class="text-indigo-600 font-medium text-lg">+</span>
                    </div>
                </div>
            </div>

            <!-- Carte Club -->
            <div class="bg-white p-4 rounded-lg shadow-sm border border-indigo-50 transition-all duration-300 hover:shadow-md hover:border-indigo-200">
                <div class="flex items-center text-indigo-700 font-medium mb-3">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    Performance Club
                </div>
                <ul class="space-y-2 text-gray-600">
                    <li class="flex items-start">
                        <div class="flex-shrink-0 w-4 h-4 mt-1">
                            <div class="w-1.5 h-1.5 bg-indigo-400 rounded-full"></div>
                        </div>
                        <span class="ml-2">Participation supérieure à la moyenne nationale</span>
                    </li>
                    <li class="flex items-start">
                        <div class="flex-shrink-0 w-4 h-4 mt-1">
                            <div class="w-1.5 h-1.5 bg-indigo-400 rounded-full"></div>
                        </div>
                        <span class="ml-2">Au moins 3 compétiteurs qualifiés</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

    <!-- Section tableau -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Compétiteur</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Club</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dernier concours</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Année</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Score moyen</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php if (!empty($competitors)): ?>
                    <?php foreach ($competitors as $competitor): ?>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10 bg-blue-100 rounded-full flex items-center justify-center">
                                    <span class="text-blue-600 font-medium">
                                        <?= strtoupper(substr($competitor['prenom_competiteur'], 0, 1)) ?>
                                    </span>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">
                                        <?= htmlspecialchars($competitor['prenom_competiteur']) ?> 
                                        <?= htmlspecialchars($competitor['nom_competiteur']) ?>
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        <?= $competitor['note_moyenne'] ?>/20 global
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            <?= htmlspecialchars($competitor['nom_club']) ?>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700">
                            <?= htmlspecialchars($competitor['dernier_concours']) ?>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            <?= htmlspecialchars($competitor['annee_victoire']) ?>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <?php 
                                $note = $competitor['note_moyenne'];
                                $colorClass = $note >= 16 ? 'bg-green-100 text-green-800' : 
                                            ($note >= 14 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800');
                                ?>
                                <span class="px-3 py-1 <?= $colorClass ?> rounded-full text-sm font-medium">
                                    <?= $note ?>
                                </span>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                            Aucun résultat trouvé pour les critères actuels
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>