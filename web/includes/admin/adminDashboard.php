<?php
require_once __DIR__ . '/../../config/DrawingContestQueries.php';
$queries = new DrawingContestQueries();

$statistiques_generale = [
    'nombre_utilisateurs' => $queries->getNumberOfUsers(),
    'nombre_club' => $queries->getClubsCount(),
    'nombre_concours' => $queries->getNumberOfContest(),
];

// Récupération du nom et prénom de l'utilisateur connecté
$name = $_SESSION['user']['prenom'] ?? 'Prénom inconnu';
$lastname = $_SESSION['user']['nom'] ?? 'Nom inconnu';

// Récupérer la section active depuis l'URL si elle existe
$activeSection = $_GET['section'] ?? '';
?>

<div class="px-4 py-6 sm:px-0">

<?php if ($activeSection === 'membres' || $activeSection === 'clubs' || $activeSection === 'concours' || empty($activeSection)) : ?>
    <!-- Statistiques rapides -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
        <!-- Nombre de clubs -->
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg transition-all duration-200 hover:shadow-lg <?= $activeSection === 'clubs' ? 'ring-2 ring-indigo-500' : '' ?> cursor-pointer"
             onclick="window.location.href='?section=clubs'">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-indigo-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                Nombre de clubs
                            </dt>
                            <dd class="flex items-baseline">
                                <div class="text-2xl font-semibold text-gray-900 dark:text-white">
                                    <?php echo $statistiques_generale['nombre_club']; ?>
                                </div>
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Nombre de concours -->
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg transition-all duration-200 hover:shadow-lg <?= $activeSection === 'concours' ? 'ring-2 ring-indigo-500' : '' ?> cursor-pointer"
             onclick="window.location.href='?section=concours'">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-indigo-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                Nombre de concours
                            </dt>
                            <dd class="flex items-baseline">
                                <div class="text-2xl font-semibold text-gray-900 dark:text-white">
                                    <?php echo $statistiques_generale['nombre_concours']; ?>
                                </div>
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Nombre d'utilisateurs -->
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg transition-all duration-200 hover:shadow-lg <?= $activeSection === 'membres' ? 'ring-2 ring-indigo-500' : '' ?> cursor-pointer"
             onclick="window.location.href='?section=membres'">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-indigo-500 rounded-md p-3">
                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">
                                Nombre d'utilisateurs
                            </dt>
                            <dd class="flex items-baseline">
                                <div class="text-2xl font-semibold text-gray-900 dark:text-white">
                                    <?php echo $statistiques_generale['nombre_utilisateurs']; ?>
                                </div>
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <?php endif; ?>

    <!-- Message d'aide par défaut -->
    <?php if (empty($activeSection)): ?>
    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg p-6 text-center w-full">
        <div class="max-w-full mx-auto">
            <div class="text-gray-600 text-2xl text-bold dark:text-gray-400 mb-4">
                Bienvenue, <?= htmlspecialchars($name) ?> <?= htmlspecialchars($lastname) ?>
            </div>
            <p class="text-gray-600 dark:text-gray-400 mb-4">
                Sélectionnez une des catégories ci-dessus pour commencer à gérer votre plateforme :
            </p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-left max-w-full mx-auto">
                <div class="p-4 border rounded-lg">
                    <h3 class="font-semibold text-indigo-600">Clubs</h3>
                    <p class="text-sm text-gray-600">Gérez les clubs, leurs informations et leurs directeurs</p>
                </div>
                <div class="p-4 border rounded-lg">
                    <h3 class="font-semibold text-indigo-600">Concours</h3>
                    <p class="text-sm text-gray-600">Supervisez les concours, leur état et leurs participants</p>
                </div>
                <div class="p-4 border rounded-lg">
                    <h3 class="font-semibold text-indigo-600">Membres</h3>
                    <p class="text-sm text-gray-600">Administrez les utilisateurs et leurs rôles</p>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    

    <!-- Sections de gestion -->
    <?php if ($activeSection === 'membres'): ?>
        <?php include 'memberGestion.php'; ?>
    <?php endif; ?>

    <?php if ($activeSection === 'clubs'): ?>
        <?php include 'clubGestion.php'; ?>
    <?php endif; ?>

    <?php if ($activeSection === 'concours'): ?>
        <?php include __DIR__ . '/../contest/contestGestion.php'; ?>
    <?php endif; ?>

    <?php if ($activeSection === 'addmember'): ?>
        <?php include 'addMember.php'; ?>
    <?php endif; ?>

    <?php if($activeSection === 'addclub'): ?>
        <?php include 'addClub.php'; ?>
    <?php endif; ?>



</div>