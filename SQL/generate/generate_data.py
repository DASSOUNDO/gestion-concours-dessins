import random
from faker import Faker
from datetime import datetime, timedelta
import sys

fake = Faker('fr_FR')

# Configuration
NB_CLUBS = 20
NB_UTILISATEURS = 200
NB_ANNEES = 8  # De 2017 à 2025
MAX_MEMBRES_PAR_CLUB = 100
NB_COMPETITEURS = 100
MAX_DESSINS_PAR_CONCOURS = 50
MAX_EVALUATIONS_PAR_DESSIN = 2  # Chaque dessin est évalué par 2 évaluateurs
MAX_EVALUATIONS_PAR_EVALUATEUR = 8  # Un évaluateur ne peut pas évaluer plus de 8 dessins par concours
MIN_CLUBS_PAR_CONCOURS = 6  # Au moins 6 clubs par concours
MIN_COMPETITEURS_PAR_CLUB = 6  # Au moins 6 compétiteurs par club participant
MIN_EVALUATEURS_PAR_CLUB = 3  # Au moins 3 évaluateurs par club participant
MAX_DESSINS_PAR_COMPETITEUR = 3  # Un compétiteur ne peut pas déposer plus de 3 dessins par concours

# Helper functions
def random_date(start, end):
    return start + timedelta(seconds=random.randint(0, int((end - start).total_seconds())))

def generate_phone():
    return '+33' + ''.join(random.choices('0123456789', k=9))

def generate_etat(date_debut, date_fin):
    today = datetime.today().date()
    if date_fin < today:
        return random.choice(['terminé', 'résultat', 'évalué'])
    elif date_debut > today:
        return 'pas commencé'
    else:
        return 'en cours'

def clean_string(text):
    """Remplace les apostrophes par un espace pour éviter les erreurs SQL."""
    return text.replace("'", " ")

# Génération des clubs
clubs = []
for i in range(1, NB_CLUBS + 1):
    ville = fake.city()
    clubs.append({
        'numClub': i,
        'nomClub': clean_string(f"Club de {ville}"),
        'adresse': clean_string(fake.address()),
        'numTelephone': generate_phone(),
        'nombreAdherents': random.randint(10, MAX_MEMBRES_PAR_CLUB),
        'ville': clean_string(ville),
        'departement': clean_string(fake.department_name()),
        'region': clean_string(fake.region())
    })

# Génération des utilisateurs
utilisateurs = []
for i in range(1, NB_UTILISATEURS + 1):
    nom = clean_string(fake.last_name())
    prenom = clean_string(fake.first_name())
    login = f"{prenom[0].lower()}{nom.lower()}"  # Format pnom
    utilisateurs.append({
        'numUtilisateur': i,
        'nom': nom,
        'prenom': prenom,
        'adresse': clean_string(fake.address()),
        'login': login,
        'motDePasse': '$2y$12$QHJNJmJMidceN9N3j3cQx.8kYIUSgS..6iMeUGhjB4vzojVDyNs0C',  # Mot de passe hashé pour "pass123"
        'numClub': random.choice(clubs)['numClub'],
        'dateNaissance': fake.date_of_birth(minimum_age=16, maximum_age=90)
    })

# Ajout d'un admin avec le login "admin"
utilisateurs.append({
    'numUtilisateur': NB_UTILISATEURS + 1,
    'nom': "Admin",
    'prenom': "Admin",
    'adresse': clean_string(fake.address()),
    'login': "admin",
    'motDePasse': '$2y$12$QHJNJmJMidceN9N3j3cQx.8kYIUSgS..6iMeUGhjB4vzojVDyNs0C',  # Mot de passe hashé pour "pass123"
    'numClub': random.choice(clubs)['numClub'],
    'dateNaissance': fake.date_of_birth(minimum_age=16, maximum_age=90)
})

# Génération des rôles spéciaux
presidents = []
administrateurs = []
directeurs = []
competiteurs = []

for user in utilisateurs:
    if user['login'] == "admin":  # L'admin est forcément un administrateur
        administrateurs.append({
            'numUtilisateur': user['numUtilisateur'],
            'dateDebut': fake.date_this_decade(),
            'numAdmin': len(administrateurs) + 1
        })
    elif random.random() < 0.05:  # 5% de chance d'être président
        presidents.append({
            'numUtilisateur': user['numUtilisateur'],
            'Prime': round(random.uniform(1000, 5000), 2),
            'numPresident': len(presidents) + 1
        })
    elif random.random() < 0.1:  # 10% de chance d'être admin
        administrateurs.append({
            'numUtilisateur': user['numUtilisateur'],
            'dateDebut': fake.date_this_decade(),
            'numAdmin': len(administrateurs) + 1
        })
    elif random.random() < 0.1:  # 10% de chance d'être directeur
        directeurs.append({
            'numUtilisateur': user['numUtilisateur'],
            'dateDebut': fake.date_this_decade(),
            'numDirecteur': len(directeurs) + 1
        })
    elif random.random() < 0.3:  # 30% de chance d'être compétiteur
        competiteurs.append({
            'numCompetiteur': user['numUtilisateur'],
            'datePremiereParticipation': fake.date_between(start_date='-5y', end_date='today')
        })

# Génération des concours (4 par année, 1 par saison)
concours_list = []
start_date = datetime(2017, 1, 1)
end_date = datetime(2025, 1, 20)

for annee in range(2017, 2025):
    for saison in ['Hiver', 'Printemps', 'Été', 'Automne']:
        date_debut = datetime(annee, (['Hiver', 'Printemps', 'Été', 'Automne'].index(saison) * 3) + 1, 1)
        date_fin = date_debut + timedelta(days=90)
        
        concours_list.append({
            'numConcours': len(concours_list) + 1,
            'theme': clean_string(fake.word().capitalize()),
            'dateDebut': date_debut.date(),
            'dateFin': date_fin.date(),
            'etat': generate_etat(date_debut.date(), date_fin.date()),
            'saison': f"{saison} {annee}"  # Saison avec année (exemple : "Printemps 2024")
        })

# Génération des participations
participations = []
dessins = []
evaluations = []

for concours in concours_list:
    # Sélection des clubs participants (au moins 6)
    clubs_participants = random.sample(clubs, k=max(MIN_CLUBS_PAR_CONCOURS, random.randint(MIN_CLUBS_PAR_CONCOURS, len(clubs))))
    
    # Sélection des compétiteurs participants (au moins 6 par club)
    competiteurs_participants = []
    for club in clubs_participants:
        competiteurs_club = [c for c in competiteurs if c['numCompetiteur'] in [u['numUtilisateur'] for u in utilisateurs if u['numClub'] == club['numClub']]]
        competiteurs_participants.extend(random.sample(competiteurs_club, k=min(MIN_COMPETITEURS_PAR_CLUB, len(competiteurs_club))))
    
    # Sélection des évaluateurs (au moins 3 par club)
    evaluateurs_participants = []
    for club in clubs_participants:
        evaluateurs_club = [u['numUtilisateur'] for u in utilisateurs if u['numClub'] == club['numClub'] and u['numUtilisateur'] not in [p['numUtilisateur'] for p in presidents]]
        evaluateurs_participants.extend(random.sample(evaluateurs_club, k=min(MIN_EVALUATEURS_PAR_CLUB, len(evaluateurs_club))))
    
    # Génération des dessins (maximum 3 par compétiteur)
    dessins_concours = []
    for competiteur in competiteurs_participants:
        nb_dessins = random.randint(1, MAX_DESSINS_PAR_COMPETITEUR)
        for _ in range(nb_dessins):
            dessin = {
                'numDessin': len(dessins) + 1,
                'commentaire': clean_string(fake.sentence()),
                'classement': None,  # Initialisé à NULL
                'dateRemise': random_date(concours['dateDebut'], concours['dateFin']),
                'numConcours': concours['numConcours'],
                'numCompetiteur': competiteur['numCompetiteur']
            }
            dessins.append(dessin)
            dessins_concours.append(dessin)
    
    # Génération des évaluations (2 évaluateurs par dessin, maximum 8 évaluations par évaluateur)
    evaluations_concours = []
    for dessin in dessins_concours:
        evaluateurs_dessin = random.sample(evaluateurs_participants, k=MAX_EVALUATIONS_PAR_DESSIN)
        for evaluateur in evaluateurs_dessin:
            evaluations.append({
                'dateEvaluation': random_date(dessin['dateRemise'], concours['dateFin'] + timedelta(days=30)),
                'note': round(random.uniform(0, 20), 1),
                'commentaire': clean_string(fake.text()),
                'numEvaluation': len(evaluations) + 1,
                'numDessin': dessin['numDessin']
            })

# Calcul des notes moyennes pour chaque dessin
notes_moyennes = {}
for dessin in dessins:
    evaluations_dessin = [e for e in evaluations if e['numDessin'] == dessin['numDessin']]
    if evaluations_dessin:
        note_moyenne = sum(e['note'] for e in evaluations_dessin) / len(evaluations_dessin)
        notes_moyennes[dessin['numDessin']] = note_moyenne
    else:
        notes_moyennes[dessin['numDessin']] = None  # Si aucun évaluateur n'a évalué le dessin

# Classement des dessins par concours
for concours in concours_list:
    dessins_concours = [d for d in dessins if d['numConcours'] == concours['numConcours']]
    
    # Tri des dessins par note moyenne (du plus élevé au plus bas)
    dessins_concours_tries = sorted(
        dessins_concours,
        key=lambda d: notes_moyennes[d['numDessin']] if notes_moyennes[d['numDessin']] is not None else -1,
        reverse=True
    )
    
    # Attribution du classement (seulement si le dessin a été évalué)
    for index, dessin in enumerate(dessins_concours_tries):
        if notes_moyennes[dessin['numDessin']] is not None:
            dessin['classement'] = index + 1  # 1er, 2e, 3e, etc.
        else:
            dessin['classement'] = None  # Classement NULL si le dessin n'est pas évalué

# Affichage des commandes SQL
print("-- Insertion des clubs")
for club in clubs:
    print(f"INSERT INTO Club VALUES ({club['numClub']}, '{club['nomClub']}', '{club['adresse']}', '{club['numTelephone']}', {club['nombreAdherents']}, '{club['ville']}', '{club['departement']}', '{club['region']}');")

print("\n-- Insertion des utilisateurs")
for user in utilisateurs:
    print(f"INSERT INTO Utilisateur VALUES ({user['numUtilisateur']}, '{user['nom']}', '{user['prenom']}', '{user['adresse']}', '{user['login']}', '{user['motDePasse']}', {user['numClub']}, '{user['dateNaissance']}');")

print("\n-- Insertion des présidents")
for p in presidents:
    print(f"INSERT INTO President VALUES ({p['numUtilisateur']}, {p['Prime']}, {p['numPresident']});")

print("\n-- Insertion des administrateurs")
for a in administrateurs:
    print(f"INSERT INTO Administrateur VALUES ({a['numUtilisateur']}, '{a['dateDebut']}', {a['numAdmin']});")

print("\n-- Insertion des directeurs")
for d in directeurs:
    print(f"INSERT INTO Directeur VALUES ({d['numUtilisateur']}, '{d['dateDebut']}', {d['numDirecteur']});")

print("\n-- Insertion des compétiteurs")
for c in competiteurs:
    print(f"INSERT INTO Competiteur VALUES ({c['numCompetiteur']}, '{c['datePremiereParticipation']}');")

print("\n-- Insertion des concours")
for c in concours_list:
    print(f"INSERT INTO Concours VALUES ({c['numConcours']}, '{c['theme']}', '{c['dateDebut']}', '{c['dateFin']}', '{c['etat']}', '{c['saison']}');")

print("\n-- Insertion des dessins")
for d in dessins:
    print(f"INSERT INTO Dessin VALUES ({d['numDessin']}, '{d['commentaire']}', {f"'{d['classement']}'" if d['classement'] is not None else 'NULL'}, '{d['dateRemise']}', {d['numConcours']}, {d['numCompetiteur']});")

print("\n-- Insertion des Evaluateurs")
for e in evaluateurs:
    print(f"INSERT INTO Evaluateur VALUES ({e['numEvaluation']}, '{e['specialite']}');")

print("\n-- Insertion des évaluations")
for e in evaluations:
    print(f"INSERT INTO Evaluation VALUES ('{e['dateEvaluation']}', {e['note']}, '{e['commentaire']}', {e['numEvaluation']}, {e['numDessin']});")

print("\n-- Insertion des relations Club-Directeur")
for cd in club_directeurs:
    print(f"INSERT INTO ClubDirecteur VALUES ({cd['numClub']}, {cd['numDirecteur']});")

print("\n-- Insertion des participations Club-Concours")
for cp in club_participations:
    print(f"INSERT INTO ClubParticipeConcours VALUES ({cp['numClub']}, {cp['numConcours']});")

print("\n-- Insertion des participations Competiteur-Concours")
for cp in competiteur_participations:
    print(f"INSERT INTO CompetiteurParticipeConcours VALUES ({cp['numCompetiteur']}, {cp['numConcours']});")

print("\n-- Insertion du Jury")
for j in jury:
    print(f"INSERT INTO Jury VALUES ({j['numEvaluation']}, {j['numConcour']});")