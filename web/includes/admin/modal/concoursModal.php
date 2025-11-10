<div
    class="relative top-20 mx-auto p-5 border max-w-xl shadow-lg rounded-md bg-white dark:bg-gray-800 dark:border-gray-700">
    <div class="mt-3">
        <div class="flex justify-between items-start">
            <h3 class="text-3xl font-bold text-gray-900 dark:text-white">Statistiques des concours</h3>
            <button onclick="toggleConcoursModal()"
                class="text-gray-400 dark:text-gray-500 hover:text-gray-500 dark:hover:text-gray-400">
                <span class="sr-only">Fermer</span>
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <div class="mt-4">
            <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Concours en cours</dt>
                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-200">
                        <?php echo $statistiques_generale['nombre_concours']; ?>
                    </dd>
                </div>
            </dl>
        </div>
        <div class="mt-5 text-center">
            <button onclick="toggleConcoursModal()"
                class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 text-base font-medium rounded-md shadow-sm hover:bg-gray-200 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 dark:focus:ring-gray-400">
                Fermer
            </button>
        </div>
    </div>
</div>