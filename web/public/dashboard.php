<?php
require_once '../includes/auth.php';
$auth = new Auth();

if (!$auth->isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$user = $auth->getCurrentUser();

?>

<!DOCTYPE html>
<html lang="fr" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - Concours de Dessin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {}
            }
        }
    </script>
    <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body class="bg-gray-100 dark:bg-gray-900 transition-colors duration-200">
<!-- Header -->
<?php include '../includes/header/header.php'; ?>

<!-- Modal des informations utilisateur -->
<div id="infosModal" class="hidden fixed inset-0 bg-gray-600 dark:bg-gray-900 bg-opacity-50 dark:bg-opacity-70 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border max-w-xl shadow-lg rounded-md bg-white dark:bg-gray-800 dark:border-gray-700">
        <div class="mt-3">
            <div class="flex justify-between items-start">
                <h3 class="text-3xl font-bold text-gray-900 dark:text-white">Vos informations</h3>
                <button onclick="toggleInfosModal()" class="text-gray-400 dark:text-gray-500 hover:text-gray-500 dark:hover:text-gray-400">
                    <span class="sr-only">Fermer</span>
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="mt-4">
                <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Nom complet</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-gray-200"><?php echo htmlspecialchars($user['prenom'] . ' ' . $user['nom']); ?></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Rôle</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-gray-200"><?php echo htmlspecialchars($user['role']); ?></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Login</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-gray-200"><?php echo htmlspecialchars($user['login']); ?></dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Date de naissance</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-gray-200"><?php echo htmlspecialchars($user['dateNaissance']); ?></dd>
                    </div>
                </dl>
            </div>
            <div class="mt-5 text-center">
                <button onclick="toggleInfosModal()" class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 text-base font-medium rounded-md shadow-sm hover:bg-gray-200 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 dark:focus:ring-gray-400">
                    Fermer
                </button>
                <button onclick="changeInfos()" class="ml-2 px-4 py-2 bg-indigo-600 dark:bg-indigo-700 text-white text-base font-medium rounded-md shadow-sm hover:bg-indigo-700 dark:hover:bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    Modifier
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal de déconnexion -->
<div id="logoutModal" class="hidden fixed inset-0 bg-gray-600 dark:bg-gray-900 bg-opacity-50 dark:bg-opacity-70 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800 dark:border-gray-700">
        <div class="mt-3 text-center">
            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white">Confirmation de déconnexion</h3>
            <div class="mt-2 px-7 py-3">
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Êtes-vous sûr de vouloir vous déconnecter ?
                </p>
            </div>
            <div class="items-center px-4 py-3">
                <button onclick="logout()" class="px-4 py-2 bg-red-600 dark:bg-red-700 text-white text-base font-medium rounded-md w-32 shadow-sm hover:bg-red-700 dark:hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-500">
                    Déconnecter
                </button>
                <button onclick="toggleLogoutModal()" class="ml-2 px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 text-base font-medium rounded-md w-32 shadow-sm hover:bg-gray-200 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 dark:focus:ring-gray-400">
                    Annuler
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Contenu principal -->
<main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">

    <?php if ($user['role'] === 'Administrateur') : ?>
        <?php include '../includes/admin/adminDashboard.php'; ?>
    <?php endif; ?>

    <?php if ($user['role'] === 'Évaluateur') : ?>
        <?php include '../includes/jury/juryDashboard.php'; ?>
    <?php endif; ?>
    
</main>

<script src="../assets/js/dashboard_scripts.js"></script>
</body>
</html>