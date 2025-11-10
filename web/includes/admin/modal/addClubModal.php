<?php
// includes/admin/modal/addClubModal.php
?>

<!-- Modal Ajout Club -->
<div id="addClubModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4">Ajouter un nouveau club</h3>
            
            <form id="addClubForm" class="space-y-4">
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

                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" id="closeAddClubModal" 
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500">
                        Annuler
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        Ajouter
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Création d'un namespace pour notre modal
const ClubModal = {
    departementsByRegion: {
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
    "Provence-Alpes-Côte d'Azur": ["04 - Alpes-de-Haute-Provence", "05 - Hautes-Alpes", "06 - Alpes-Maritimes", "13 - Bouches-du-Rhône", "83 - Var", "84 - Vaucluse"]
 },

    init: function() {
        this.modal = document.getElementById('addClubModal');
        this.closeBtn = document.getElementById('closeAddClubModal');
        this.form = document.getElementById('addClubForm');
        this.regionSelect = document.getElementById('regionSelect');
        this.departementSelect = document.getElementById('departementSelect');
        this.phoneInput = this.form ? this.form.querySelector('input[name="numTelephone"]') : null;

        if (!this.modal || !this.form) {
            console.error('Éléments du modal non trouvés');
            return;
        }

        this.bindEvents();
    },

    bindEvents: function() {
        // Gestionnaire de changement de région
        if (this.regionSelect) {
            this.regionSelect.addEventListener('change', () => {
                this.updateDepartements();
            });
        }

        // Gestionnaire de numéro de téléphone
        if (this.phoneInput) {
            this.phoneInput.addEventListener('input', (e) => {
                this.handlePhoneInput(e);
            });
        }

        // Gestionnaire de fermeture
        if (this.closeBtn) {
            this.closeBtn.addEventListener('click', () => {
                this.close();
            });
        }

        // Fermeture en cliquant en dehors
        this.modal.addEventListener('click', (e) => {
            if (e.target === this.modal) {
                this.close();
            }
        });

        // Gestionnaire de soumission
        if (this.form) {
            this.form.addEventListener('submit', (e) => {
                this.handleSubmit(e);
            });
        }
    },

    updateDepartements: function() {
        const selectedRegion = this.regionSelect.value;
        this.departementSelect.innerHTML = '<option value="">Sélectionnez un département</option>';
        
        if (selectedRegion && this.departementsByRegion[selectedRegion]) {
            this.departementsByRegion[selectedRegion].forEach(dept => {
                const option = document.createElement('option');
                option.value = dept;
                option.textContent = dept;
                this.departementSelect.appendChild(option);
            });
            this.departementSelect.disabled = false;
        } else {
            this.departementSelect.disabled = true;
        }
    },

    handlePhoneInput: function(e) {
        let value = this.phoneInput.value.replace(/\D/g, '');
        if (value.length > 9) {
            value = value.slice(0, 9);
        }
        this.phoneInput.value = value;
    },

    open: function() {
        if (this.modal) {
            this.modal.classList.remove('hidden');
        }
    },

    close: function() {
        if (this.modal) {
            this.modal.classList.add('hidden');
            this.form.reset();
            this.departementSelect.disabled = true;
            this.departementSelect.innerHTML = '<option value="">Sélectionnez d\'abord une région</option>';
        }
    },

    async handleSubmit(e) {
        e.preventDefault();
        
        const formData = new FormData(this.form);
        formData.set('numTelephone', '+33' + formData.get('numTelephone'));
        
        try {
            const response = await fetch('../includes/admin/addClub.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();
            
            if(result.success) {
                alert('Club ajouté avec succès!');
                this.close();
                window.location.reload();
            } else {
                alert('Erreur lors de l\'ajout du club: ' + result.message);
            }
        } catch (error) {
            console.error('Erreur:', error);
            alert('Erreur lors de l\'ajout du club');
        }
    }
};

// Initialisation du modal quand le DOM est chargé
document.addEventListener('DOMContentLoaded', () => {
    ClubModal.init();
    // Définir la fonction d'ouverture globale
    window.openAddClubModal = () => ClubModal.open();
});
</script>