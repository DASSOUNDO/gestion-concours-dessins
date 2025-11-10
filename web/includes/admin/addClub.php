<?php
// includes/admin/addClub.php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/DrawingContestQueries.php';

$queries = new DrawingContestQueries();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Formater le numéro de téléphone
        $_POST['numTelephone'] = '+33' . $_POST['numTelephone'];

        if ($queries->addClub($_POST)) {
            $success = "Club ajouté avec succès !";
        }
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>

<div class="p-6 bg-white rounded-lg shadow-lg">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Ajouter un nouveau club</h2>
        <a href="javascript:history.back()"
           class="text-gray-600 hover:text-gray-800 flex items-center">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Retour
        </a>
    </div>

    <?php if (isset($success)): ?>
        <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
            <p><strong><?= htmlspecialchars($success) ?></strong></p>
        </div>
        <script>
        // Attendre 1 seconde avant de rediriger vers la section club
        setTimeout(() => {
            window.location.href = '?section=clubs';
        }, 1000);
    </script>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            <p><strong>Erreur :</strong> <?= htmlspecialchars($error) ?></p>
        </div>
    <?php endif; ?>

    <form method="POST" class="space-y-6">
        <div>
            <label class="block text-sm font-medium text-gray-700">Nom du club</label>
            <input type="text" name="nomClub" required
                   class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Adresse</label>
            <input type="text" name="adresse" required
                   class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Téléphone</label>
            <div class="relative">
                <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">+33</span>
                <input type="tel" name="numTelephone" required pattern="[0-9]{9}"
                       placeholder="6XXXXXXXX" maxlength="9"
                       class="mt-1 block w-full rounded-md border border-gray-300 pl-12 pr-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>
            <p class="text-xs text-gray-500 mt-1">Format: 6XXXXXXXX (sans le 0 initial)</p>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Ville</label>
            <input type="text" name="ville" required
                   class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Région</label>
            <select name="region" required id="regionSelect"
                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                <option value="">Sélectionnez une région</option>
                <option value="Auvergne-Rhône-Alpes">Auvergne-Rhône-Alpes</option>
                <option value="Bourgogne-Franche-Comté">Bourgogne-Franche-Comté</option>
                <option value="Bretagne">Bretagne</option>
                <option value="Centre-Val de Loire">Centre-Val de Loire</option>
                <option value="Corse">Corse</option>
                <option value="Grand Est">Grand Est</option>
                <option value="Hauts-de-France">Hauts-de-France</option>
                <option value="Île-de-France">Île-de-France</option>
                <option value="Normandie">Normandie</option>
                <option value="Nouvelle-Aquitaine">Nouvelle-Aquitaine</option>
                <option value="Occitanie">Occitanie</option>
                <option value="Pays de la Loire">Pays de la Loire</option>
                <option value="Provence-Alpes-Côte d'Azur">Provence-Alpes-Côte d'Azur</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Département</label>
            <select name="departement" required id="departementSelect" disabled
                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 disabled:bg-gray-100">
                <option value="">Sélectionnez d'abord une région</option>
            </select>
        </div>

        <div class="flex justify-end space-x-4 pt-4">
            <a href="javascript:history.back()"
               class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500">
                Annuler
            </a>
            <button type="submit"
                    class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
                Ajouter le club
            </button>
        </div>
    </form>
</div>

<script>
    const departementsByRegion = {
        "Auvergne-Rhône-Alpes": ["01 - Ain", "03 - Allier", "07 - Ardèche", "15 - Cantal", "26 - Drôme", "38 - Isère", "42 - Loire", "43 - Haute-Loire", "63 - Puy-de-Dôme", "69 - Rhône", "73 - Savoie", "74 - Haute-Savoie"],
        "Bourgogne-Franche-Comté": ["21 - Côte-d'Or", "25 - Doubs", "39 - Jura", "58 - Nièvre", "70 - Haute-Saône", "71 - Saône-et-Loire", "89 - Yonne", "90 - Territoire de Belfort"],
        "Bretagne": ["22 - Côtes-d'Armor", "29 - Finistère", "35 - Ille-et-Vilaine", "56 - Morbihan"],
        "Centre-Val de Loire": ["18 - Cher", "28 - Eure-et-Loir", "36 - Indre", "37 - Indre-et-Loire", "41 - Loir-et-Cher", "45 - Loiret"],
        "Corse": ["2A - Corse-du-Sud", "2B - Haute-Corse"],
        "Grand Est": ["08 - Ardennes", "10 - Aube", "51 - Marne", "52 - Haute-Marne", "54 - Meurthe-et-Moselle", "55 - Meuse", "57 - Moselle", "67 - Bas-Rhin", "68 - Haut-Rhin", "88 - Vosges"],
        "Hauts-de-France": ["02 - Aisne", "59 - Nord", "60 - Oise", "62 - Pas-de-Calais", "80 - Somme"],
        "Île-de-France": ["75 - Paris", "77 - Seine-et-Marne", "78 - Yvelines", "91 - Essonne", "92 - Hauts-de-Seine", "93 - Seine-Saint-Denis", "94 - Val-de-Marne", "95 - Val-d'Oise"],
        "Normandie": ["14 - Calvados", "27 - Eure", "50 - Manche", "61 - Orne", "76 - Seine-Maritime"],
        "Nouvelle-Aquitaine": ["16 - Charente", "17 - Charente-Maritime", "19 - Corrèze", "23 - Creuse", "24 - Dordogne", "33 - Gironde", "40 - Landes", "47 - Lot-et-Garonne", "64 - Pyrénées-Atlantiques", "79 - Deux-Sèvres", "86 - Vienne", "87 - Haute-Vienne"],
        "Occitanie": ["09 - Ariège", "11 - Aude", "12 - Aveyron", "30 - Gard", "31 - Haute-Garonne", "32 - Gers", "34 - Hérault", "46 - Lot", "48 - Lozère", "65 - Hautes-Pyrénées", "66 - Pyrénées-Orientales", "81 - Tarn", "82 - Tarn-et-Garonne"],
        "Pays de la Loire": ["44 - Loire-Atlantique", "49 - Maine-et-Loire", "53 - Mayenne", "72 - Sarthe", "85 - Vendée"],
        "Provence-Alpes-Côte d'Azur": ["04 - Alpes-de-Haute-Provence", "05 - Hautes-Alpes", "06 - Alpes-Maritimes", "13 - Bouches-du-Rhône", "83 - Var", "84 - Vaucluse"]};

    document.addEventListener('DOMContentLoaded', function() {
        const regionSelect = document.getElementById('regionSelect');
        const departementSelect = document.getElementById('departementSelect');
        const phoneInput = document.querySelector('input[name="numTelephone"]');

        // Gestion du changement de région
        regionSelect.addEventListener('change', function() {
            const selectedRegion = this.value;
            departementSelect.innerHTML = '<option value="">Sélectionnez un département</option>';

            if (selectedRegion && departementsByRegion[selectedRegion]) {
                departementsByRegion[selectedRegion].forEach(dept => {
                    const option = document.createElement('option');
                    option.value = dept;
                    option.textContent = dept;
                    departementSelect.appendChild(option);
                });
                departementSelect.disabled = false;
            } else {
                departementSelect.disabled = true;
            }
        });

        // Gestion de l'input téléphone
        phoneInput.addEventListener('input', function(e) {
            let value = this.value.replace(/\D/g, '');
            if (value.length > 9) {
                value = value.slice(0, 9);
            }
            this.value = value;
        });
    });
</script>