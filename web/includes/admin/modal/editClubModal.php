<?php
// includes/admin/modal/editClubModal.php

// Fonction pour récupérer les directeurs disponibles
require_once __DIR__ . '/../../../config/DrawingContestQueries.php';
$queries = new DrawingContestQueries();
$directors = $queries->getAvailableDirectors(); // À implémenter dans DrawingContestQueries
?>

<!-- Modal Modification Club -->
<div id="editClubModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-[800px] shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-medium leading-6 text-gray-900">Modifier le club</h3>
                <button id="closeEditClubModal" class="text-gray-400 hover:text-gray-500">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            
            <div class="grid grid-cols-2 gap-6">
                <!-- Informations du club -->
                <div class="space-y-4">
                    <form id="editClubForm" class="space-y-4">
                        <input type="hidden" name="numClub" id="editClubId">
                        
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
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Ville</label>
                            <input type="text" name="ville" required 
                                   class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Région</label>
                            <select name="region" required id="editRegionSelect"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                                <!-- Options ajoutées dynamiquement -->
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Département</label>
                            <select name="departement" required id="editDepartementSelect"
                                    class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                                <!-- Options ajoutées dynamiquement -->
                            </select>
                        </div>
                    </form>
                </div>

                <!-- Gestion des directeurs -->
                <div class="border-l pl-6">
                    <h4 class="font-medium text-gray-900 mb-4">Directeurs du club</h4>
                    
                    <div class="space-y-4">
                        <div id="currentDirectors" class="space-y-2">
                            <!-- Liste des directeurs actuels -->
                        </div>

                        <div class="border-t pt-4">
                            <h5 class="text-sm font-medium text-gray-700 mb-2">Ajouter un directeur</h5>
                            <select id="newDirectorSelect" class="w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none">
                                <option value="">Sélectionner un directeur</option>
                                <?php foreach ($directors as $director): ?>
                                <option value="<?= htmlspecialchars($director['numUtilisateur']) ?>">
                                    <?= htmlspecialchars($director['prenom'] . ' ' . $director['nom']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                            <button type="button" id="addDirectorBtn" 
                                    class="mt-2 w-full bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600 transition-colors">
                                Ajouter le directeur
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6">
                <button type="button" class="close-modal px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400">
                    Annuler
                </button>
                <button type="submit" form="editClubForm" 
                        class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">
                    Enregistrer les modifications
                </button>
            </div>
        </div>
    </div>
</div>

<script>
const EditClubModal = {
    departementsByRegion: {
        "Auvergne-Rhône-Alpes": ["01 - Ain", "03 - Allier", "07 - Ardèche", "15 - Cantal", "26 - Drôme", "38 - Isère", "42 - Loire", "43 - Haute-Loire", "63 - Puy-de-Dôme", "69 - Rhône", "73 - Savoie", "74 - Haute-Savoie"],
        // ... (même objet que pour addClubModal)
    },

    init() {
        this.modal = document.getElementById('editClubModal');
        this.form = document.getElementById('editClubForm');
        this.closeButtons = this.modal.querySelectorAll('.close-modal, #closeEditClubModal');
        this.regionSelect = document.getElementById('editRegionSelect');
        this.departementSelect = document.getElementById('editDepartementSelect');
        this.addDirectorBtn = document.getElementById('addDirectorBtn');
        this.newDirectorSelect = document.getElementById('newDirectorSelect');
        this.currentDirectors = document.getElementById('currentDirectors');

        this.initializeRegionSelect();
        this.bindEvents();
    },

    initializeRegionSelect() {
        this.regionSelect.innerHTML = '<option value="">Sélectionnez une région</option>';
        Object.keys(this.departementsByRegion).forEach(region => {
            const option = document.createElement('option');
            option.value = region;
            option.textContent = region;
            this.regionSelect.appendChild(option);
        });
    },

    bindEvents() {
        this.regionSelect.addEventListener('change', () => this.updateDepartements());
        
        this.closeButtons.forEach(button => {
            button.addEventListener('click', () => this.close());
        });

        this.modal.addEventListener('click', (e) => {
            if (e.target === this.modal) this.close();
        });

        this.form.addEventListener('submit', (e) => this.handleSubmit(e));
        
        // Gestion des directeurs
        if (this.addDirectorBtn) {
            this.addDirectorBtn.addEventListener('click', () => this.addDirector());
        }
    },

    updateDepartements() {
        const selectedRegion = this.regionSelect.value;
        this.departementSelect.innerHTML = '<option value="">Sélectionnez un département</option>';
        
        if (selectedRegion) {
            this.departementsByRegion[selectedRegion].forEach(dept => {
                const option = document.createElement('option');
                option.value = dept;
                option.textContent = dept;
                this.departementSelect.appendChild(option);
            });
        }
    },

    async loadClubData(clubId) {
        try {
            const response = await fetch(`../includes/admin/getClubData.php?clubId=${clubId}`);
            const data = await response.json();
            
            if (data.success) {
                this.fillFormData(data.club);
                this.displayDirectors(data.directors);
            } else {
                throw new Error(data.message);
            }
        } catch (error) {
            console.error('Erreur lors du chargement des données:', error);
            alert('Erreur lors du chargement des données du club');
        }
    },

    fillFormData(club) {
        Object.keys(club).forEach(key => {
            const input = this.form.querySelector(`[name="${key}"]`);
            if (input) {
                if (key === 'numTelephone') {
                    // Supprimer le préfixe +33 si présent
                    input.value = club[key].replace('+33', '');
                } else {
                    input.value = club[key];
                }
            }
        });

        // Mettre à jour les départements après avoir sélectionné la région
        if (club.region) {
            this.regionSelect.value = club.region;
            this.updateDepartements();
            this.departementSelect.value = club.departement;
        }
    },

    displayDirectors(directors) {
        this.currentDirectors.innerHTML = '';
        directors.forEach(director => {
            const div = document.createElement('div');
            div.className = 'flex items-center justify-between bg-gray-50 p-2 rounded';
            div.innerHTML = `
                <span>${director.prenom} ${director.nom}</span>
                <button type="button" data-director-id="${director.numUtilisateur}"
                        class="text-red-600 hover:text-red-800 remove-director">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            `;
            this.currentDirectors.appendChild(div);

            // Ajouter l'événement de suppression
            div.querySelector('.remove-director').addEventListener('click', (e) => {
                this.removeDirector(director.numUtilisateur);
            });
        });
    },

    async addDirector() {
        const directorId = this.newDirectorSelect.value;
        if (!directorId) return;

        const clubId = this.form.querySelector('[name="numClub"]').value;
        
        try {
            const response = await fetch('../includes/admin/addClubDirector.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `clubId=${clubId}&directorId=${directorId}`
            });

            const result = await response.json();
            
            if (result.success) {
                await this.loadClubData(clubId); // Recharger les données
                this.newDirectorSelect.value = ''; // Réinitialiser la sélection
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            console.error('Erreur:', error);
            alert('Erreur lors de l\'ajout du directeur');
        }
    },

    async removeDirector(directorId) {
        if (!confirm('Êtes-vous sûr de vouloir retirer ce directeur du club ?')) return;

        const clubId = this.form.querySelector('[name="numClub"]').value;
        
        try {
            const response = await fetch('../includes/admin/removeClubDirector.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `clubId=${clubId}&directorId=${directorId}`
            });

            const result = await response.json();
            
            if (result.success) {
                await this.loadClubData(clubId); // Recharger les données
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            console.error('Erreur:', error);
            alert('Erreur lors de la suppression du directeur');
        }
    },

    async handleSubmit(e) {
        e.preventDefault();
        
        const formData = new FormData(this.form);
        formData.set('numTelephone', '+33' + formData.get('numTelephone'));
        
        try {
            const response = await fetch('../includes/admin/updateClub.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();
            
            if (result.success) {
                alert('Club modifié avec succès!');
                this.close();
                window.location.reload();
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            console.error('Erreur:', error);
            alert('Erreur lors de la modification du club');
        }
    },

    open(clubId) {
        this.modal.classList.remove('
        hidden');
            this.loadClubData(clubId);
            },

            close() {
            this.modal.classList.add('hidden');
            }
        };

        document.addEventListener('DOMContentLoaded', () => {
            EditClubModal.init();
        });
        </script>