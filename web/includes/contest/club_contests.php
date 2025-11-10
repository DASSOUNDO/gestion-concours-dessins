<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/DrawingContestQueries.php';

$error = null;
$successMessage = null;
$clubs = [];
$contests = [];

try {
    $queries = new DrawingContestQueries();
    
    // Récupération des paramètres
    $clubId = isset($_GET['club']) ? (int)$_GET['club'] : null;
    $season = isset($_GET['season']) ? strtoupper(trim($_GET['season'])) : null;
    
    // Récupération de la liste des clubs
    $clubs = $queries->getClubsWithDirectors();
    
    // Si on a un club et une saison, on récupère les concours
    if ($clubId && $season) {
        $contests = $queries->getClubContestsBySeason($clubId, $season);
        
        // Si aucun concours trouvé, on met un message informatif
        if (empty($contests)) {
            $successMessage = "Aucun concours trouvé pour ce club durant cette saison.";
        }
    }
    
} catch (Exception $e) {
    $error = "Une erreur est survenue : " . $e->getMessage();
    error_log("Erreur page club_contests: " . $e->getMessage());
}

// Récupération du nom du club sélectionné pour l'affichage
$selectedClubName = '';
if ($clubId && !empty($clubs)) {
    foreach ($clubs as $club) {
        if ($club['numClub'] == $clubId) {
            $selectedClubName = $club['nomClub'];
            break;
        }
    }
}
?>

    <h1 class="text-3xl font-bold text-gray-800 mb-6">Historique des participations</h1>

    <!-- Navigation des résultats -->
    <?php if ($clubId && $season): ?>
        <div class="flex items-center space-x-2 mb-6">
            <button onclick="backToClubSelection()" 
                    class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                ← Changer de club
            </button>
            <button onclick="backToSeasonSelection()" 
                    class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                ← Changer de saison
            </button>
            <div class="ml-4 text-sm text-gray-600">
                Club : <span class="font-medium"><?= htmlspecialchars($selectedClubName) ?></span> •
                Saison : <span class="font-medium"><?= $season ?></span>
            </div>
        </div>
    <?php endif; ?>

    <!-- Section de recherche -->
    <div class="bg-white p-6 rounded-lg shadow-md mb-8 <?= ($clubId && $season) ? 'hidden' : '' ?>">
        <form method="get" id="searchForm">
            <input type="hidden" name="section" value="concours">
            <input type="hidden" name="subsection" value="club-contests">
            <input type="hidden" name="club" id="selectedClub" value="<?= htmlspecialchars($clubId ?? '') ?>">

            <!-- Étape 1: Sélection du club -->
            <div id="clubSelection" class="<?= !$clubId ? '' : 'hidden' ?>">
                <h2 class="text-lg font-medium text-gray-800 mb-4">Étape 1: Sélectionnez un club</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <?php foreach ($clubs as $club): ?>
                        <div class="club-card cursor-pointer bg-gray-50 border-2 border-gray-200 rounded-lg p-4 hover:bg-blue-50 hover:border-blue-200 transition-all duration-300"
                             onclick="selectClubAndProceed('<?= $club['numClub'] ?>', '<?= htmlspecialchars($club['nomClub']) ?>')">
                            <div class="font-medium text-gray-900"><?= htmlspecialchars($club['nomClub']) ?></div>
                            <div class="text-sm text-gray-500 mt-1">
                                <span class="inline-block bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs">
                                    <?= $club['nombreMembres'] ?> membres
                                </span>
                            </div>
                            <div class="text-xs text-gray-400 mt-2">
                                <?= htmlspecialchars($club['ville']) ?> • 
                                <?= htmlspecialchars($club['departement']) ?> • 
                                <?= htmlspecialchars($club['region']) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Étape 2: Sélection de la saison -->
            <div id="seasonSelection" class="<?= $clubId && !$season ? '' : 'hidden' ?>">
                <div class="flex items-center mb-4">
                    <button type="button" onclick="backToClubSelection()" class="mr-2 text-gray-600 hover:text-gray-800">
                        ← Retour
                    </button>
                    <h2 class="text-lg font-medium text-gray-800">Étape 2: Sélectionnez une saison</h2>
                </div>
                
                <div class="selected-club mb-4 p-3 bg-blue-50 rounded-lg">
                    <div class="text-sm text-blue-800">Club sélectionné:</div>
                    <div class="font-medium text-blue-900" id="selectedClubName"></div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <?php 
                    $seasons = [
                        'PRINTEMPS' => ['emoji' => '🌸', 'label' => 'Printemps'],
                        'ETE' => ['emoji' => '☀️', 'label' => 'Été'],
                        'AUTOMNE' => ['emoji' => '🍂', 'label' => 'Automne'],
                        'HIVER' => ['emoji' => '❄️', 'label' => 'Hiver']
                    ];
                    ?>
                    <?php foreach ($seasons as $value => $details): ?>
                        <button type="button"
                                onclick="submitWithSeason('<?= $value ?>')"
                                class="season-card p-6 bg-gray-50 rounded-lg border-2 border-gray-200 hover:bg-blue-50 hover:border-blue-200 transition-all duration-300 text-left">
                            <div class="text-2xl mb-2"><?= $details['emoji'] ?></div>
                            <div class="font-medium text-gray-900"><?= $details['label'] ?></div>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </form>
    </div>

    <!-- Messages d'erreur/succès -->
    <?php if ($error): ?>
        <div class="bg-red-50 border border-red-200 text-red-800 rounded-lg p-4 mb-6">
            <p><?= htmlspecialchars($error) ?></p>
        </div>
    <?php endif; ?>

    <?php if ($successMessage): ?>
        <div class="bg-blue-50 border border-blue-200 text-blue-800 rounded-lg p-4 mb-6">
            <p><?= htmlspecialchars($successMessage) ?></p>
        </div>
    <?php endif; ?>

    <!-- Affichage des résultats -->
    <?php if ($clubId && $season): ?>
        <?php if (!empty($contests)): ?>
            <div class="space-y-4">
                <?php foreach ($contests as $contest): ?>
                <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h2 class="text-xl font-semibold text-gray-800">
                                <?= htmlspecialchars($contest['theme']) ?>
                            </h2>
                            <p class="text-sm text-gray-500 mt-1">
                                <?= date('d/m/Y', strtotime($contest['start_date'])) ?> - 
                                <?= date('d/m/Y', strtotime($contest['end_date'])) ?>
                            </p>
                            <p class="text-sm text-indigo-600 mt-1">
                                <?= htmlspecialchars($contest['full_season']) ?>
                            </p>
                        </div>
                        <span class="px-3 py-1 text-sm rounded-full <?= $contest['state'] === 'terminé' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' ?>">
                            <?= ucfirst($contest['state']) ?>
                        </span>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                        <div>
                            <p class="text-gray-500">ID Concours</p>
                            <p class="font-medium">#<?= $contest['contest_id'] ?></p>
                        </div>
                        <div>
                            <p class="text-gray-500">Compétiteurs</p>
                            <p class="font-medium"><?= $contest['total_competitors'] ?? 'N/A' ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="bg-yellow-50 p-4 rounded-lg">
                <p class="text-yellow-800">
                    Aucun concours trouvé pour cette saison.
                </p>
            </div>
        <?php endif; ?>
    <?php endif; ?>


<script>
function selectClubAndProceed(clubId, clubName) {
    document.getElementById('selectedClub').value = clubId;
    document.getElementById('selectedClubName').textContent = clubName;
    document.getElementById('clubSelection').classList.add('hidden');
    document.getElementById('seasonSelection').classList.remove('hidden');
}

function backToClubSelection() {
    window.location.href = window.location.pathname + '?section=concours&subsection=club-contests';
}

function backToSeasonSelection() {
    const clubId = document.getElementById('selectedClub').value;
    window.location.href = window.location.pathname + '?section=concours&subsection=club-contests&club=' + clubId;
}

function submitWithSeason(season) {
    const form = document.getElementById('searchForm');
    const seasonInput = document.createElement('input');
    seasonInput.type = 'hidden';
    seasonInput.name = 'season';
    seasonInput.value = season;
    form.appendChild(seasonInput);
    form.submit();
}
</script>

<style>
.club-card, .season-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.club-card:hover, .season-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
}
</style>