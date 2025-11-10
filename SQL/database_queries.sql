-- ======= UTILISATEURS =======

-- Recherche utilisateur avec tous les rôles
SELECT u.*,
    CASE 
        WHEN p.numUtilisateur IS NOT NULL THEN 'Président'
        WHEN a.numUtilisateur IS NOT NULL THEN 'Administrateur'
        WHEN d.numUtilisateur IS NOT NULL THEN 'Directeur'
        WHEN comp.numCompetiteur IS NOT NULL THEN 'Compétiteur'
        WHEN e.numEvaluation IS NOT NULL THEN 'Évaluateur'
        ELSE 'Membre'
    END as role
FROM Utilisateur u
LEFT JOIN President p ON u.numUtilisateur = p.numUtilisateur
LEFT JOIN Administrateur a ON u.numUtilisateur = a.numUtilisateur
LEFT JOIN Directeur d ON u.numUtilisateur = d.numUtilisateur
LEFT JOIN Competiteur comp ON u.numUtilisateur = comp.numCompetiteur
LEFT JOIN Evaluateur e ON u.numUtilisateur = e.numEvaluation;

-- Utilisateurs par tranche d'âge
SELECT 
    CASE 
        WHEN TIMESTAMPDIFF(YEAR, dateNaissance, CURDATE()) < 18 THEN 'Moins de 18 ans'
        WHEN TIMESTAMPDIFF(YEAR, dateNaissance, CURDATE()) BETWEEN 18 AND 25 THEN '18-25 ans'
        WHEN TIMESTAMPDIFF(YEAR, dateNaissance, CURDATE()) BETWEEN 26 AND 40 THEN '26-40 ans'
        ELSE 'Plus de 40 ans'
    END as tranche_age,
    COUNT(*) as nombre
FROM Utilisateur
GROUP BY tranche_age;

-- Utilisateurs multi-rôles
SELECT u.*, COUNT(DISTINCT role.role_type) as nombre_roles
FROM Utilisateur u
LEFT JOIN (
    SELECT numUtilisateur, 'President' as role_type FROM President
    UNION ALL
    SELECT numUtilisateur, 'Administrateur' FROM Administrateur
    UNION ALL
    SELECT numUtilisateur, 'Directeur' FROM Directeur
) role ON u.numUtilisateur = role.numUtilisateur
GROUP BY u.numUtilisateur
HAVING nombre_roles > 1;

-- ======= CONCOURS =======

-- Statistiques complètes des concours
SELECT 
    c.*,
    COUNT(DISTINCT cpc.numCompetiteur) as nombre_participants,
    COUNT(DISTINCT d.numDessin) as nombre_dessins,
    COUNT(DISTINCT e.numEvaluation) as nombre_evaluations,
    AVG(e.note) as moyenne_notes,
    MIN(e.note) as note_min,
    MAX(e.note) as note_max
FROM Concours c
LEFT JOIN CompetiteurParticipeConcours cpc ON c.numConcours = cpc.numConcours
LEFT JOIN Dessin d ON c.numConcours = d.numConcours
LEFT JOIN Evaluation e ON d.numDessin = e.numDessin
GROUP BY c.numConcours;

-- Concours les plus populaires par participation
SELECT 
    c.*,
    COUNT(DISTINCT cpc.numCompetiteur) as participants,
    COUNT(DISTINCT cl.numClub) as clubs_participants
FROM Concours c
LEFT JOIN CompetiteurParticipeConcours cpc ON c.numConcours = cpc.numConcours
LEFT JOIN ClubParticipeConcours cl ON c.numConcours = cl.numConcours
GROUP BY c.numConcours
ORDER BY participants DESC;

-- Évolution des participations par saison
SELECT 
    c.saison,
    COUNT(DISTINCT c.numConcours) as nombre_concours,
    COUNT(DISTINCT cpc.numCompetiteur) as total_participants,
    COUNT(DISTINCT d.numDessin) as total_dessins,
    AVG(e.note) as moyenne_globale
FROM Concours c
LEFT JOIN CompetiteurParticipeConcours cpc ON c.numConcours = cpc.numConcours
LEFT JOIN Dessin d ON c.numConcours = d.numConcours
LEFT JOIN Evaluation e ON d.numDessin = e.numDessin
GROUP BY c.saison
ORDER BY c.saison;

-- ======= DESSINS ET ÉVALUATIONS =======

-- Notes moyennes par dessin avec détails
SELECT 
    d.*,
    u.nom as competiteur_nom,
    u.prenom as competiteur_prenom,
    c.theme as concours_theme,
    COUNT(e.numEvaluation) as nombre_evaluations,
    AVG(e.note) as note_moyenne,
    GROUP_CONCAT(DISTINCT eval.specialite) as specialites_evaluateurs
FROM Dessin d
JOIN Competiteur comp ON d.numCompetiteur = comp.numCompetiteur
JOIN Utilisateur u ON comp.numCompetiteur = u.numUtilisateur
JOIN Concours c ON d.numConcours = c.numConcours
LEFT JOIN Evaluation e ON d.numDessin = e.numDessin
LEFT JOIN Evaluateur eval ON e.numEvaluation = eval.numEvaluation
GROUP BY d.numDessin;

-- Distribution des notes par évaluateur
SELECT 
    u.nom as evaluateur_nom,
    eval.specialite,
    COUNT(*) as nombre_evaluations,
    AVG(e.note) as moyenne_donnee,
    STDDEV(e.note) as ecart_type_notes,
    MIN(e.note) as note_min,
    MAX(e.note) as note_max
FROM Evaluation e
JOIN Evaluateur eval ON e.numEvaluation = eval.numEvaluation
JOIN Utilisateur u ON eval.numEvaluation = u.numUtilisateur
GROUP BY e.numEvaluation;

-- Analyse temporelle des remises de dessins
SELECT 
    c.numConcours,
    c.theme,
    DATEDIFF(d.dateRemise, c.dateDebut) as jours_apres_debut,
    COUNT(*) as nombre_remises
FROM Dessin d
JOIN Concours c ON d.numConcours = c.numConcours
GROUP BY c.numConcours, DATEDIFF(d.dateRemise, c.dateDebut)
ORDER BY c.numConcours, jours_apres_debut;

-- ======= CLUBS ET COMPÉTITIONS =======

-- Performance des clubs
SELECT 
    c.nomClub,
    c.region,
    COUNT(DISTINCT u.numUtilisateur) as nombre_membres,
    COUNT(DISTINCT cpc.numConcours) as concours_participes,
    COUNT(DISTINCT d.numDessin) as dessins_soumis,
    AVG(e.note) as moyenne_notes_club,
    COUNT(DISTINCT CASE WHEN d.classement = 1 THEN d.numDessin END) as nombre_victoires
FROM Club c
LEFT JOIN Utilisateur u ON c.numClub = u.numClub
LEFT JOIN ClubParticipeConcours cpc ON c.numClub = cpc.numClub
LEFT JOIN Competiteur comp ON u.numUtilisateur = comp.numCompetiteur
LEFT JOIN Dessin d ON comp.numCompetiteur = d.numCompetiteur
LEFT JOIN Evaluation e ON d.numDessin = e.numDessin
GROUP BY c.numClub;

-- Analyse régionale
SELECT 
    c.region,
    COUNT(DISTINCT c.numClub) as nombre_clubs,
    COUNT(DISTINCT u.numUtilisateur) as nombre_membres,
    COUNT(DISTINCT d.numDessin) as nombre_dessins,
    AVG(e.note) as moyenne_region
FROM Club c
LEFT JOIN Utilisateur u ON c.numClub = u.numClub
LEFT JOIN Competiteur comp ON u.numUtilisateur = comp.numCompetiteur
LEFT JOIN Dessin d ON comp.numCompetiteur = d.numCompetiteur
LEFT JOIN Evaluation e ON d.numDessin = e.numDessin
GROUP BY c.region
ORDER BY nombre_membres DESC;

-- ======= STATISTIQUES AVANCÉES =======

-- Progression des compétiteurs
SELECT 
    u.nom,
    u.prenom,
    comp.datePremiereParticipation,
    COUNT(DISTINCT d.numDessin) as total_dessins,
    AVG(e.note) as moyenne_generale,
    AVG(CASE WHEN YEAR(d.dateRemise) = YEAR(CURDATE()) THEN e.note END) as moyenne_annee_courante,
    COUNT(DISTINCT CASE WHEN d.classement = 1 THEN d.numDessin END) as victoires
FROM Competiteur comp
JOIN Utilisateur u ON comp.numCompetiteur = u.numUtilisateur
LEFT JOIN Dessin d ON comp.numCompetiteur = d.numCompetiteur
LEFT JOIN Evaluation e ON d.numDessin = e.numDessin
GROUP BY comp.numCompetiteur;

-- Analyse des commentaires (requiert MySQL FULLTEXT index)
SELECT 
    d.numDessin,
    d.commentaire as commentaire_dessin,
    GROUP_CONCAT(e.commentaire) as commentaires_evaluations,
    AVG(e.note) as note_moyenne
FROM Dessin d
LEFT JOIN Evaluation e ON d.numDessin = e.numDessin
WHERE d.commentaire LIKE '%excellent%' 
   OR d.commentaire LIKE '%amélioration%'
   OR e.commentaire LIKE '%excellent%'
   OR e.commentaire LIKE '%amélioration%'
GROUP BY d.numDessin;

-- ======= REQUÊTES ADMINISTRATIVES =======

-- Charge de travail des évaluateurs
SELECT 
    u.nom,
    u.prenom,
    eval.specialite,
    COUNT(e.numDessin) as evaluations_total,
    COUNT(DISTINCT d.numConcours) as concours_evalues,
    AVG(DATEDIFF(e.dateEvaluation, d.dateRemise)) as delai_moyen_evaluation
FROM Evaluateur eval
JOIN Utilisateur u ON eval.numEvaluation = u.numUtilisateur
LEFT JOIN Evaluation e ON eval.numEvaluation = e.numEvaluation
LEFT JOIN Dessin d ON e.numDessin = d.numDessin
GROUP BY eval.numEvaluation;

-- Suivi des délais
SELECT 
    c.numConcours,
    c.theme,
    c.dateDebut,
    c.dateFin,
    MIN(d.dateRemise) as premiere_remise,
    MAX(d.dateRemise) as derniere_remise,
    MIN(e.dateEvaluation) as premiere_evaluation,
    MAX(e.dateEvaluation) as derniere_evaluation,
    CASE 
        WHEN MAX(d.dateRemise) > c.dateFin THEN 'Retard dans les remises'
        WHEN MAX(e.dateEvaluation) IS NULL THEN 'Évaluations manquantes'
        ELSE 'Complété'
    END as statut
FROM Concours c
LEFT JOIN Dessin d ON c.numConcours = d.numConcours
LEFT JOIN Evaluation e ON d.numDessin = e.numDessin
GROUP BY c.numConcours;

-- ======= REQUÊTES DE MAINTENANCE =======

-- Détection des anomalies
SELECT 
    'Utilisateurs sans club' as anomalie,
    COUNT(*) as nombre
FROM Utilisateur
WHERE numClub IS NULL
UNION ALL
SELECT 
    'Dessins sans évaluation',
    COUNT(*)
FROM Dessin d
LEFT JOIN Evaluation e ON d.numDessin = e.numDessin
WHERE e.numEvaluation IS NULL
    AND (SELECT etat FROM Concours c WHERE c.numConcours = d.numConcours) = 'terminé'
UNION ALL
SELECT 
    'Concours sans jury',
    COUNT(*)
FROM Concours c
LEFT JOIN Jury j ON c.numConcours = j.numConcour
WHERE j.numEvaluation IS NULL
    AND c.etat != 'pas commencé';

-- Intégrité des données
SELECT 
    c.numConcours,
    c.theme,
    COUNT(DISTINCT d.numDessin) as nombre_dessins,
    COUNT(DISTINCT e.numEvaluation) as nombre_evaluations,
    CASE 
        WHEN COUNT(DISTINCT d.numDessin) = 0 THEN 'Pas de dessins'
        WHEN COUNT(DISTINCT e.numEvaluation) = 0 THEN 'Pas d''évaluations'
        WHEN COUNT(DISTINCT e.numEvaluation) < COUNT(DISTINCT d.numDessin) THEN 'Évaluations manquantes'
        ELSE 'OK'
    END as statut
FROM Concours c
LEFT JOIN Dessin d ON c.numConcours = d.numConcours
LEFT JOIN Evaluation e ON d.numDessin = e.numDessin
GROUP BY c.numConcours
HAVING statut != 'OK';

-- ======= REQUÊTES DE REPORTING =======

-- Rapport mensuel d'activité
SELECT 
    DATE_FORMAT(COALESCE(c.dateDebut, d.dateRemise, e.dateEvaluation), '%Y-%m') as mois,
    COUNT(DISTINCT c.numConcours) as nouveaux_concours,
    COUNT(DISTINCT d.numDessin) as nouveaux_dessins,
    COUNT(DISTINCT e.numEvaluation) as nouvelles_evaluations,
    AVG(e.note) as moyenne_notes
FROM Concours c
LEFT JOIN Dessin d ON c.numConcours = d.numConcours
LEFT JOIN Evaluation e ON d.numDessin = e.numDessin
WHERE COALESCE(c.dateDebut, d.dateRemise, e.dateEvaluation) >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
GROUP BY mois
ORDER BY mois DESC;

-- Top performances
WITH RankedDessins AS (
    SELECT 
        d.numDessin,
        u.nom,
        u.prenom,
        cl.nomClub,
        c.theme,
        AVG(e.note) as moyenne_note,
        RANK() OVER (PARTITION BY d.numConcours ORDER BY AVG(e.note) DESC) as rang_concours
    FROM Dessin d
    JOIN Competiteur comp ON d.numCompetiteur = comp.numCompetiteur
    JOIN Utilisateur u ON comp.numCompetiteur = u.numUtilisateur
    JOIN Club cl ON u.numClub = cl.numClub
    JOIN Concours c ON d.numConcours = c.numConcours
    JOIN Evaluation e ON d.numDessin = e.numDessin
    GROUP BY d.numDessin
)
SELECT *
FROM RankedDessins
WHERE rang_concours <= 3
ORDER BY numConcours DESC, rang_concours;

-- ======= ANALYSES TEMPORELLES =======

-- Évolution des notes moyennes par compétiteur
WITH CompetiteurProgress AS (
    SELECT 
        comp.numCompetiteur,
        u.nom,
        u.prenom,
        c.dateDebut,
        AVG(e.note) as moyenne_concours,
        ROW_NUMBER() OVER (PARTITION BY comp.numCompetiteur ORDER BY c.dateDebut) as numero_concours
    FROM Competiteur comp
    JOIN Utilisateur u ON comp.numCompetiteur = u.numUtilisateur
    JOIN Dessin d ON comp.numCompetiteur = d.numCompetiteur
    JOIN Concours c ON d.numConcours = c.numConcours
    JOIN Evaluation e ON d.numDessin = e.numDessin
    GROUP BY comp.numCompetiteur, c.numConcours
)
SELECT 
    numCompetiteur,
    nom,
    prenom,
    numero_concours,
    moyenne_concours,
    AVG(moyenne_concours) OVER (PARTITION BY numCompetiteur ORDER BY numero_concours) as moyenne_cumulative
FROM CompetiteurProgress;

-- Analyse saisonnière des participations
SELECT 
    c.saison,
    MONTH(c.dateDebut) as mois_debut,
    COUNT(DISTINCT c.numConcours) as nombre_concours,
    COUNT(DISTINCT cpc.numCompetiteur) as nombre_participants,
    COUNT(DISTINCT d.numDessin) as nombre_dessins,
    AVG(e.note) as moyenne_notes
FROM Concours c
LEFT JOIN CompetiteurParticipeConcours cpc ON c.numConcours = cpc.numConcours
LEFT JOIN Dessin d ON c.numConcours = d.numConcours
LEFT JOIN Evaluation e ON d.numDessin = e.numDessin
GROUP BY c.saison, MONTH(c.dateDebut)
ORDER BY c.saison, mois_debut;

-- ======= ANALYSES GÉOGRAPHIQUES =======

-- Performance par région et département
SELECT 
    c.region,
    c.departement,
    COUNT(DISTINCT c.numClub) as nombre_clubs,
    COUNT(DISTINCT u.numUtilisateur) as nombre_membres,
    COUNT(DISTINCT d.numDessin) as nombre_dessins,
    AVG(e.note) as moyenne_notes,
    RANK() OVER (PARTITION BY c.region ORDER BY AVG(e.note) DESC) as rang_dans_region
FROM Club c
LEFT JOIN Utilisateur u ON c.numClub = u.numClub
LEFT JOIN Competiteur comp ON u.numUtilisateur = comp.numCompetiteur
LEFT JOIN Dessin d ON comp.numCompetiteur = d.numCompetiteur
LEFT JOIN Evaluation e ON d.numDessin = e.numDessin
GROUP BY c.region, c.departement;

-- ======= ANALYSES DES ÉVALUATEURS =======

-- Cohérence des évaluations
WITH EvaluateurStats AS (
    SELECT 
        eval.numEvaluation,
        u.nom,
        u.prenom,
        eval.specialite,
        AVG(e.note) as moyenne_notes,
        STDDEV(e.note) as ecart_type,
        COUNT(*) as nombre_evaluations
    FROM Evaluateur eval
    JOIN Utilisateur u ON eval.numEvaluation = u.numUtilisateur
    JOIN Evaluation e ON eval.numEvaluation = e.numEvaluation
    GROUP BY eval.numEvaluation
)
SELECT 
    *,
    CASE 
        WHEN ecart_type > 2 THEN 'Notes très variables'
        WHEN ecart_type BETWEEN 1 AND 2 THEN 'Notes modérément variables'
        ELSE 'Notes cohérentes'
    END as coherence_notation
FROM EvaluateurStats
ORDER BY nombre_evaluations DESC;

-- ======= ANALYSES PRÉDICTIVES =======

-- Prédiction de participation aux prochains concours
WITH ParticipationHistory AS (
    SELECT 
        comp.numCompetiteur,
        COUNT(DISTINCT cpc.numConcours) as concours_participes,
        COUNT(DISTINCT CASE 
            WHEN c.dateDebut >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH) 
            THEN cpc.numConcours 
        END) as concours_recents,
        AVG(e.note) as moyenne_notes
    FROM Competiteur comp
    JOIN CompetiteurParticipeConcours cpc ON comp.numCompetiteur = cpc.numCompetiteur
    JOIN Concours c ON cpc.numConcours = c.numConcours
    LEFT JOIN Dessin d ON comp.numCompetiteur = d.numCompetiteur
    LEFT JOIN Evaluation e ON d.numDessin = e.numDessin
    GROUP BY comp.numCompetiteur
)
SELECT 
    u.nom,
    u.prenom,
    ph.*,
    CASE 
        WHEN concours_recents >= 2 AND moyenne_notes >= 7 THEN 'Très probable'
        WHEN concours_recents >= 1 OR moyenne_notes >= 7 THEN 'Probable'
        WHEN concours_participes > 0 THEN 'Possible'
        ELSE 'Peu probable'
    END as probabilite_participation
FROM ParticipationHistory ph
JOIN Utilisateur u ON ph.numCompetiteur = u.numUtilisateur;

-- ======= ANALYSES DE TENDANCES =======

-- Tendances des thèmes de concours
SELECT 
    c.theme,
    COUNT(DISTINCT c.numConcours) as nombre_concours,
    COUNT(DISTINCT cpc.numCompetiteur) as total_participants,
    AVG(e.note) as moyenne_notes,
    VARIANCE(e.note) as variance_notes
FROM Concours c
LEFT JOIN CompetiteurParticipeConcours cpc ON c.numConcours = cpc.numConcours
LEFT JOIN Dessin d ON c.numConcours = d.numConcours
LEFT JOIN Evaluation e ON d.numDessin = e.numDessin
GROUP BY c.theme
HAVING nombre_concours > 1
ORDER BY total_participants DESC;

-- ======= RAPPORTS DE PERFORMANCE =======

-- Tableau de bord des clubs
SELECT 
    c.nomClub,
    c.region,
    COUNT(DISTINCT u.numUtilisateur) as membres_actifs,
    COUNT(DISTINCT comp.numCompetiteur) as competiteurs,
    COUNT(DISTINCT CASE WHEN d.classement = 1 THEN d.numDessin END) as premieres_places,
    AVG(e.note) as moyenne_club,
    RANK() OVER (ORDER BY AVG(e.note) DESC) as classement_general
FROM Club c
LEFT JOIN Utilisateur u ON c.numClub = u.numClub
LEFT JOIN Competiteur comp ON u.numUtilisateur = comp.numCompetiteur
LEFT JOIN Dessin d ON comp.numCompetiteur = d.numCompetiteur
LEFT JOIN Evaluation e ON d.numDessin = e.numDessin
GROUP BY c.numClub;

-- ======= REQUÊTES D'OPTIMISATION =======

-- Charge des évaluateurs
SELECT 
    e.numEvaluation,
    u.nom,
    u.prenom,
    COUNT(ev.numDessin) as evaluations_en_cours,
    AVG(DATEDIFF(ev.dateEvaluation, d.dateRemise)) as temps_moyen_evaluation
FROM Evaluateur e
JOIN Utilisateur u ON e.numEvaluation = u.numUtilisateur
LEFT JOIN Evaluation ev ON e.numEvaluation = ev.numEvaluation
LEFT JOIN Dessin d ON ev.numDessin = d.numDessin
GROUP BY e.numEvaluation
ORDER BY evaluations_en_cours DESC;

-- Suggestions d'affectation des évaluateurs
WITH EvaluateurDisponibilite AS (
    SELECT 
        e.numEvaluation,
        u.nom,
        u.prenom,
        e.specialite,
        COUNT(ev.numDessin) as charge_actuelle
    FROM Evaluateur e
    JOIN Utilisateur u ON e.numEvaluation = u.numUtilisateur
    LEFT JOIN Evaluation ev ON e.numEvaluation = ev.numEvaluation
    GROUP BY e.numEvaluation
)
SELECT 
    d.numDessin,
    d.numConcours,
    ed.numEvaluation as evaluateur_suggere,
    ed.nom,
    ed.specialite,
    ed.charge_actuelle
FROM Dessin d
CROSS JOIN EvaluateurDisponibilite ed
LEFT JOIN Evaluation e ON d.numDessin = e.numDessin
WHERE e.numEvaluation IS NULL
AND ed.charge_actuelle < (SELECT AVG(charge_actuelle) FROM EvaluateurDisponibilite)
ORDER BY ed.charge_actuelle;