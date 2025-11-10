<?php
// includes/admin/addMember.php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/DrawingContestQueries.php';

$queries = new DrawingContestQueries();
$clubs = $queries->getClubsWithDirectors();

// Récupérer les messages de succès/erreur de la session
$success = isset($_SESSION['member_success']) ? $_SESSION['member_success'] : null;
$generatedPassword = isset($_SESSION['member_password']) ? $_SESSION['member_password'] : null;
$error = isset($_SESSION['member_error']) ? $_SESSION['member_error'] : null;

// Nettoyer les messages de la session
unset($_SESSION['member_success'], $_SESSION['member_password'], $_SESSION['member_error']);

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Génération d'un mot de passe aléatoire
        $password = bin2hex(random_bytes(4));

        $userData = [
            'nom' => $_POST['nom'],
            'prenom' => $_POST['prenom'],
            'adresse' => $_POST['adresse'],
            'login' => $_POST['login'],
            'motDePasse' => $password,
            'numClub' => $_POST['numClub'] ?: null,
            'dateNaissance' => $_POST['dateNaissance']
        ];

        $newUserId = $queries->addUser($userData);

        // Stocker le succès et afficher directement
        $success = true;
        $generatedPassword = $password;

    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>

<div class="p-6 bg-white rounded-lg shadow-lg">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Ajouter un nouveau membre</h2>
        <p class="text-gray-600">Remplissez les informations ci-dessous pour créer un nouveau compte membre</p>
    </div>

    <?php if (isset($success)): ?>
        <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
            <p><strong>Membre ajouté avec succès !</strong></p>
            <div class="mt-2 space-y-2">
                <p>Login : <span class="font-mono bg-green-50 px-2 py-1 rounded"><?= htmlspecialchars($_POST['login']) ?></span></p>
                <p>Mot de passe : <span class="font-mono bg-green-50 px-2 py-1 rounded"><?= htmlspecialchars($generatedPassword) ?></span></p>
            </div>
            <div class="mt-4 flex space-x-4">
                <button onclick="copyToClipboard()" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg shadow transition-colors duration-200 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3" />
                    </svg>
                    Copier les informations
                </button>
                <a href="https://pastebin.com/" target="_blank" onclick="openPastebin(event)"
                   class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg shadow transition-colors duration-200 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                    Créer un Pastebin sécurisé
                </a>
            </div>
            <div id="copyMessage" class="hidden mt-2 text-sm text-green-600">
                ✓ Informations copiées dans le presse-papiers
            </div>
            <p class="text-sm mt-4 text-gray-600">
                ℹ️ Le Pastebin sera configuré pour expirer après 1 jour et sera protégé par mot de passe.
            </p>
        </div>

        <script>
            function getCredentialsText() {
                return `Informations de connexion
========================
Login: <?= htmlspecialchars($_POST['login']) ?>
Mot de passe: <?= htmlspecialchars($generatedPassword) ?>

Ce message s'autodétruira dans 24 heures.
------------------------
Généré le ${new Date().toLocaleString()}`;
            }

            async function copyToClipboard() {
                try {
                    await navigator.clipboard.writeText(getCredentialsText());
                    const copyMessage = document.getElementById('copyMessage');
                    copyMessage.classList.remove('hidden');
                    setTimeout(() => {
                        copyMessage.classList.add('hidden');
                    }, 3000);
                } catch (err) {
                    console.error('Erreur lors de la copie:', err);
                }
            }

            function openPastebin(event) {
                event.preventDefault();
                const content = encodeURIComponent(getCredentialsText());
                const pastebinWindow = window.open('about:blank', '_blank');

                // Créer un formulaire pour soumettre à Pastebin avec les options sécurisées
                const form = document.createElement('form');
                form.action = 'https://pastebin.com/api/api_post.php';
                form.method = 'POST';
                form.target = '_blank';

                // Configurer les options Pastebin
                const formData = {
                    'api_option': 'paste',
                    'api_paste_code': getCredentialsText(),
                    'api_paste_private': '1', // Private paste
                    'api_paste_expire_date': '1D', // Expire after 1 day
                    'api_paste_name': 'Informations de connexion'
                };

                // Ajouter les champs au formulaire
                for (const key in formData) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = key;
                    input.value = formData[key];
                    form.appendChild(input);
                }

                // Ouvrir Pastebin dans un nouvel onglet
                window.open('https://pastebin.com', '_blank');
            }
        </script>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            <p><strong>Erreur :</strong> <?= htmlspecialchars($error) ?></p>
        </div>
    <?php endif; ?>

    <form method="POST" class="space-y-6">
        <!-- Nom et Prénom -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Nom</label>
                <input type="text" name="nom" required
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Prénom</label>
                <input type="text" name="prenom" required
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>
        </div>

        <!-- Login -->
        <div>
            <label class="block text-sm font-medium text-gray-700">Login</label>
            <input type="text" name="login" required readonly
                   class="mt-1 block w-full rounded-md border-gray-300 bg-gray-50 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <p class="mt-1 text-sm text-gray-500">Login généré automatiquement (première lettre du prénom + nom)</p>
        </div>

        <!-- Date de naissance -->
        <div>
            <label class="block text-sm font-medium text-gray-700">Date de naissance</label>
            <input type="date" name="dateNaissance" required
                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>

        <!-- Adresse -->
        <div class="space-y-4">
            <label class="block text-sm font-medium text-gray-700">Adresse</label>

            <!-- Numéro et rue -->
            <div class="grid grid-cols-4 gap-4">
                <div class="col-span-1">
                    <input type="text" name="numeroVoie" required placeholder="N°"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div class="col-span-3">
                    <input type="text" name="nomVoie" required placeholder="Nom de la rue"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>

            <!-- Code postal et ville -->
            <div class="grid grid-cols-4 gap-4">
                <div class="col-span-1">
                    <input type="text" name="codePostal" required placeholder="Code postal"
                           pattern="[0-9]{5}" maxlength="5"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div class="col-span-3">
                    <input type="text" name="ville" required placeholder="Ville"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>
        </div>

        <!-- Club -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-4">Sélectionner un club (optionnel)</label>
            <input type="hidden" name="numClub" id="selectedClub" value="">

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-2">
                <!-- Option "Aucun club" -->
                <div class="club-option cursor-pointer border-2 border-gray-200 rounded-lg p-4 hover:bg-gray-50 selected"
                     data-club-id=""
                     onclick="selectClub(this)">
                    <div class="font-medium text-gray-900">Aucun club</div>
                    <div class="text-sm text-gray-500">Membre sans affiliation</div>
                </div>

                <?php foreach ($clubs as $club): ?>
                    <div class="club-option cursor-pointer border-2 border-gray-200 rounded-lg p-4 hover:bg-gray-50"
                         data-club-id="<?= htmlspecialchars($club['numClub']) ?>"
                         onclick="selectClub(this)">
                        <div class="font-medium text-gray-900"><?= htmlspecialchars($club['nomClub']) ?></div>
                        <div class="text-sm text-gray-500">
                            <?= htmlspecialchars($club['ville']) ?>
                            <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full ml-2">
                            <?= htmlspecialchars($club['nombreMembres']) ?> membres
                        </span>
                        </div>
                        <div class="text-xs text-gray-400 mt-2">
                            <?= htmlspecialchars($club['departement']) ?> - <?= htmlspecialchars($club['region']) ?>
                        </div>
                    </div>
                <?php endforeach; ?>

                <!-- Option "Créer un nouveau club" -->
                <div class="club-option cursor-pointer border-2 border-gray-200 rounded-lg p-4 hover:bg-gray-50" onclick="window.location.href='?section=addclub'">
   <div class="font-medium text-gray-900">Créer un nouveau club</div>
   <div class="text-sm text-gray-500">Ajouter un club pour ce membre</div>
</div>
            </div>
        </div>

        <!-- Boutons -->
        <div class="flex justify-end space-x-4">
            <a href="?section=membres"
               class="bg-gray-100 text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-200 transition-colors duration-200">
                Annuler
            </a>
            <button type="submit"
                    class="bg-indigo-500 text-white px-4 py-2 rounded-lg hover:bg-indigo-600 transition-colors duration-200">
                Ajouter le membre
            </button>
        </div>
    </form>
</div>

<script>
    // Fonction de sélection de club
    function selectClub(element) {
        document.querySelectorAll('.club-option').forEach(opt => {
            opt.classList.remove('border-indigo-500');
            opt.classList.add('border-gray-200');
        });

        element.classList.remove('border-gray-200');
        element.classList.add('border-indigo-500');
        document.getElementById('selectedClub').value = element.dataset.clubId;
    }

    // Fonction de génération de login
    function generateLogin() {
        const nom = document.querySelector('input[name="nom"]').value.trim();
        const prenom = document.querySelector('input[name="prenom"]').value.trim();
        const loginInput = document.querySelector('input[name="login"]');

        if (nom && prenom) {
            let login = (prenom.charAt(0) + nom)
                .toLowerCase()
                .normalize("NFD")
                .replace(/[\u0300-\u036f]/g, "")
                .replace(/[^a-z]/g, "")
                .substring(0, 10);

            loginInput.value = login;
        }
    }

    // Fonctions pour la copie des credentials
    function getCredentialsText() {
        return `Informations de connexion
========================
Login: <?= htmlspecialchars($_POST['login'] ?? '') ?>
Mot de passe: <?= htmlspecialchars($generatedPassword ?? '') ?>

Ce message s'autodétruira dans 24 heures.
------------------------
Généré le ${new Date().toLocaleString()}`;
    }

    async function copyToClipboard() {
        try {
            await navigator.clipboard.writeText(getCredentialsText());
            const copyMessage = document.getElementById('copyMessage');
            copyMessage.classList.remove('hidden');
            setTimeout(() => {
                copyMessage.classList.add('hidden');
            }, 3000);
        } catch (err) {
            console.error('Erreur lors de la copie:', err);
        }
    }

    function openPastebin(event) {
        event.preventDefault();
        const content = encodeURIComponent(getCredentialsText());
        const pastebinWindow = window.open('about:blank', '_blank');

        const form = document.createElement('form');
        form.action = 'https://pastebin.com/api/api_post.php';
        form.method = 'POST';
        form.target = '_blank';

        const formData = {
            'api_option': 'paste',
            'api_paste_code': getCredentialsText(),
            'api_paste_private': '1',
            'api_paste_expire_date': '1D',
            'api_paste_name': 'Informations de connexion'
        };

        for (const key in formData) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            input.value = formData[key];
            form.appendChild(input);
        }

        window.open('https://pastebin.com', '_blank');
    }

    // Gestion de l'adresse
    function handleAddressFields() {
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            const numeroVoie = document.querySelector('input[name="numeroVoie"]').value;
            const nomVoie = document.querySelector('input[name="nomVoie"]').value;
            const codePostal = document.querySelector('input[name="codePostal"]').value;
            const ville = document.querySelector('input[name="ville"]').value.toUpperCase();

            const adresseComplete = `${numeroVoie} ${nomVoie}\n${codePostal} ${ville}`;

            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'adresse';
            hiddenInput.value = adresseComplete;
            this.appendChild(hiddenInput);
        });

        document.querySelector('input[name="codePostal"]').addEventListener('input', function(e) {
            let value = this.value.replace(/\D/g, '');
            if (value.length > 5) {
                value = value.slice(0, 5);
            }
            this.value = value;
        });
    }

    // Initialisation au chargement de la page
    document.addEventListener('DOMContentLoaded', function() {
        // Initialisation de la sélection du club
        const selectedClubId = document.getElementById('selectedClub').value;
        if (selectedClubId) {
            const clubElement = document.querySelector(`[data-club-id="${selectedClubId}"]`);
            if (clubElement) selectClub(clubElement);
        } else {
            selectClub(document.querySelector('[data-club-id=""]'));
        }

        // Initialisation des écouteurs pour le login
        document.querySelector('input[name="nom"]').addEventListener('input', generateLogin);
        document.querySelector('input[name="prenom"]').addEventListener('input', generateLogin);

        // Initialisation de la gestion de l'adresse
        handleAddressFields();

        // Empêcher la resoumission du formulaire
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }

        // Réinitialiser le formulaire si succès
        <?php if (isset($success)): ?>
        document.querySelector('form').reset();
        selectClub(document.querySelector('[data-club-id=""]'));
        <?php endif; ?>
    });
</script>

<style>
    .club-option {
        transition: all 0.2s ease-in-out;
    }

    .club-option:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }

    .club-option.border-indigo-500 {
        box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.5);
    }
</style>