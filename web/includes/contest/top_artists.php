<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/DrawingContestQueries.php';

try {
    $queries = new DrawingContestQueries();
    $artists = $queries->getTopArtists();
    
    // Regrouper par utilisateur
    $groupedArtists = [];
    foreach ($artists as $artist) {
        $id = $artist['numUtilisateur'];
        if (!isset($groupedArtists[$id])) {
            $groupedArtists[$id] = [
                'nom' => $artist['nom'],
                'prenom' => $artist['prenom'],
                'dessins' => []
            ];
        }
        $groupedArtists[$id]['dessins'][] = [
            'numDessin' => $artist['numDessin'],
            'moyenne' => $artist['moyenne']
        ];
    }
} catch (Exception $e) {
    die("Erreur : " . $e->getMessage());
}
?>
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Artistes d'élite</h1>
    
    <div class="mb-4 bg-purple-50 p-4 rounded-lg">
        <p class="text-sm text-purple-800">
            Seuls les dessins avec une moyenne supérieure à 18/20 sont listés
        </p>
    </div>

    <?php if (!empty($groupedArtists)): ?>
    <div class="space-y-6">
        <?php foreach ($groupedArtists as $id => $artist): ?>
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-xl font-semibold text-gray-800">
                        <?= htmlspecialchars($artist['prenom']) ?> 
                        <?= htmlspecialchars($artist['nom']) ?>
                    </h2>
                    <p class="text-sm text-gray-500">
                        ID Utilisateur : <?= $id ?>
                    </p>
                </div>
                <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">
                <?php 
$count = count($artist['dessins']);
echo $count . ' dessin' . ($count > 1 ? 's' : '') . ' exceptionnel' . ($count > 1 ? 's' : '');
?>
                </span>
            </div>

            <div class="space-y-2">
                <?php foreach ($artist['dessins'] as $dessin): ?>
                <div class="flex items-center justify-between bg-gray-50 p-3 rounded-lg">
                    <div class="flex items-center space-x-2">
                        <span class="text-gray-500">#<?= $dessin['numDessin'] ?></span>
                        <div class="w-24 bg-gray-200 rounded-full h-2">
                            <div class="bg-green-500 h-2 rounded-full" 
                                 style="width: <?= ($dessin['moyenne'] / 20) * 100 ?>%">
                            </div>
                        </div>
                    </div>
                    <span class="font-medium text-green-600">
                        <?= $dessin['moyenne'] ?>/20
                    </span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="bg-yellow-50 p-4 rounded-lg">
        <p class="text-yellow-800">
            Aucun artiste n'a encore atteint ce niveau d'excellence
        </p>
    </div>
    <?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Animation des barres de progression
    document.querySelectorAll('.bg-green-500').forEach(bar => {
        const targetWidth = bar.style.width;
        bar.style.width = '0';
        setTimeout(() => {
            bar.style.transition = 'width 1s ease-out';
            bar.style.width = targetWidth;
        }, 100);
    });
});
</script>