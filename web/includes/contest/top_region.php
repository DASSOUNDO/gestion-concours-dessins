<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/DrawingContestQueries.php';

try {
    $queries = new DrawingContestQueries();
    $regions = $queries->getAllRegionsByScore();
    $totalRegions = count($regions);
    
} catch (Exception $e) {
    die("Erreur : " . $e->getMessage());
}
?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Classement des régions</h1>

    <?php if (!empty($regions)): ?>
    <div class="space-y-4">
        <?php foreach ($regions as $index => $region): ?>
        <div class="<?= $index === 0 ? 'bg-gradient-to-r from-indigo-50 to-blue-50 border-2 border-indigo-200' : 'bg-white' ?> rounded-lg shadow-md p-6 transition-all hover:shadow-lg">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="<?= $index === 0 ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-600' ?> w-12 h-12 rounded-full flex items-center justify-center">
                        <span class="font-bold">#<?= $index + 1 ?></span>
                    </div>
                    
                    <div>
                        <h2 class="text-xl font-semibold text-gray-800">
                            <?= htmlspecialchars($region['region']) ?>
                            <?php if($index === 0): ?>
                            <span class="ml-2 bg-yellow-100 text-yellow-800 text-sm px-2 py-1 rounded-full">🏆 Meilleure région</span>
                            <?php endif; ?>
                        </h2>
                        <p class="text-sm text-gray-500">
                            <?= $region['nombre_dessins'] ?> dessins évalués
                        </p>
                    </div>
                </div>

                <div class="text-right">
                    <div class="text-2xl font-bold text-indigo-600">
                        <?= $region['moyenne_notes'] ?>/20
                    </div>
                    <div class="text-sm text-gray-500">
                        Moyenne régionale
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <div class="flex items-center space-x-2">
                    <div class="w-full bg-gray-200 rounded-full h-2.5">
                        <div 
                            class="h-2.5 rounded-full <?= $region['moyenne_notes'] >= 15 ? 'bg-green-500' : ($region['moyenne_notes'] >= 10 ? 'bg-yellow-500' : 'bg-red-500') ?>" 
                            style="width: <?= ($region['moyenne_notes'] / 20) * 100 ?>%"
                        ></div>
                    </div>
                    <span class="text-sm text-gray-500">
                        <?= number_format(($region['moyenne_notes'] / 20) * 100, 1) ?>%
                    </span>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <?php else: ?>
    <div class="bg-yellow-50 p-4 rounded-lg">
        <p class="text-yellow-800">
            Aucune donnée disponible pour établir un classement
        </p>
    </div>
    <?php endif; ?>

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Animation des barres de progression
    document.querySelectorAll('[class*="bg-"] > div').forEach(progressBar => {
        const originalWidth = progressBar.style.width;
        progressBar.style.width = '0';
        setTimeout(() => {
            progressBar.style.transition = 'width 1s ease-out';
            progressBar.style.width = originalWidth;
        }, 100);
    });
});
</script>