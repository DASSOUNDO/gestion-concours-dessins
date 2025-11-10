<?php

class DrawingContestQueries
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * ======= MÉTHODES D'AUTHENTIFICATION =======
     */

     public function authenticateUser($login, $password)
     {
         $sql = "SELECT u.*, 
                 CASE 
                     WHEN p.numPresident IS NOT NULL THEN 'Président'
                     WHEN a.numAdmin IS NOT NULL THEN 'Administrateur'
                     WHEN d.numDirecteur IS NOT NULL THEN 'Directeur'
                     WHEN comp.numCompetiteur IS NOT NULL THEN 'Compétiteur'
                     WHEN ev.numEvaluateur IS NOT NULL THEN 'Évaluateur'
                     ELSE 'Membre'
                 END as role
             FROM Utilisateur u
             LEFT JOIN President p ON u.numUtilisateur = p.numPresident
             LEFT JOIN Administrateur a ON u.numUtilisateur = a.numAdmin
             LEFT JOIN Directeur d ON u.numUtilisateur = d.numDirecteur
             LEFT JOIN Competiteur comp ON u.numUtilisateur = comp.numCompetiteur
             LEFT JOIN Evaluateur ev ON u.numUtilisateur = ev.numEvaluateur
             WHERE u.login = ?";

        $user = $this->db->fetchOne($sql, [$login]);

        // Pour déboguer
        error_log("User found: " . print_r($user, true));
        error_log("Password verification: " . ($user ? "attempting verify" : "no user found"));
        if ($user) {
            error_log("Stored hash: " . $user['motDePasse']);
            error_log("Verification result: " . (password_verify($password, $user['motDePasse']) ? "true" : "false"));
        }

        if ($user && password_verify($password, $user['motDePasse'])) {
            return $user;
        }

        return null;
    }
    /**
     * ======= MÉTHODES UTILISATEUR =======
     */

    public function getNumberOfUsers()
    {
        $sql = "SELECT COUNT(*) as count FROM Utilisateur";
        $result = $this->db->fetchOne($sql);
        return $result['count'];
    }

    /**
     * ======= MÉTHODES CONCOURS =======
     */


    public function getNumberOfContest()
    {
        $sql = "SELECT COUNT(*) as count FROM Concours";
        $result = $this->db->fetchOne($sql);
        return $result['count'];
    }

    /**
     * ======= MÉTHODES DESSINS =======
     */


    /**
     * ======= MÉTHODES ÉVALUATION =======
     */


     public function submitEvaluation($data)
     {
         $sql = "INSERT INTO Evaluation (dateEvaluation, note, commentaire, 
                                       numEvaluateur, numDessin)
                 VALUES (?, ?, ?, ?, ?)";
     
         return $this->db->query($sql, [
             $data['dateEvaluation'],
             $data['note'],
             $data['commentaire'],
             $data['numEvaluateur'], // Changé de numEvaluation
             $data['numDessin']
         ]);
     }

    /**
     * ======= MÉTHODES CLUB =======
     */

    public function getClubsCount()
    {
        $sql = "SELECT COUNT(*) as count FROM Club";
        $result = $this->db->fetchOne($sql);
        return $result['count'];
    }

    public function getClubStats($clubId)
{
    $sql = "SELECT c.*,
                COUNT(DISTINCT u.numUtilisateur) as nombreMembres,
                COUNT(DISTINCT cpc.numConcours) as nombreConcoursParticipes,
                COUNT(DISTINCT CASE WHEN d.classement = 1 THEN d.numDessin END) as nombreVictoires
            FROM Club c
            LEFT JOIN Utilisateur u ON c.numClub = u.numClub
            LEFT JOIN ClubParticipeConcours cpc ON c.numClub = cpc.numClub
            LEFT JOIN Competiteur comp ON u.numUtilisateur = comp.numCompetiteur
            LEFT JOIN Dessin d ON comp.numCompetiteur = d.numCompetiteur
            WHERE c.numClub = ?
            GROUP BY c.numClub";

    return $this->db->fetchOne($sql, [$clubId]);
}

public function getClubsWithDirectors()
{
    $sql = "SELECT c.*, 
            GROUP_CONCAT(DISTINCT CONCAT(u.prenom, ' ', u.nom) SEPARATOR ', ') as directeurs,
            COUNT(DISTINCT us.numUtilisateur) as nombreMembres
            FROM Club c
            LEFT JOIN ClubDirecteur cd ON c.numClub = cd.numClub
            LEFT JOIN Directeur d ON cd.numDirecteur = d.numDirecteur
            LEFT JOIN Utilisateur u ON d.numDirecteur = u.numUtilisateur
            LEFT JOIN Utilisateur us ON c.numClub = us.numClub
            GROUP BY c.numClub
            ORDER BY c.nomClub ASC";

    return $this->db->fetchAll($sql);
}

    public function addClub($data)
    {
        try {
            // Générer un nouveau numClub (vous pouvez adapter selon votre logique)
            $sql = "SELECT MAX(numClub) as maxNum FROM Club";
            $result = $this->db->fetchOne($sql);
            $newNumClub = ($result['maxNum'] ?? 0) + 1;

            $sql = "INSERT INTO Club (numClub, nomClub, adresse, numTelephone, ville, departement, region) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)";

            $params = [
                $newNumClub,
                $data['nomClub'],
                $data['adresse'],
                $data['numTelephone'],
                $data['ville'],
                $data['departement'],
                $data['region']
            ];

            $this->db->query($sql, $params);
            return true;
        } catch (Exception $e) {
            error_log("Erreur lors de l'ajout du club : " . $e->getMessage());
            throw new Exception("Impossible d'ajouter le club");
        }
    }

    /**
     * Vérifie si un club a un directeur associé
     * 
     * @param int $clubId L'ID du club à vérifier
     * @return bool true si le club a au moins un directeur, false sinon
     */
    public function hasDirector($clubId)
    {
        $sql = "SELECT COUNT(*) as count 
            FROM ClubDirecteur 
            WHERE numClub = ?";

        $result = $this->db->fetchOne($sql, [$clubId]);
        return ($result['count'] > 0);
    }

    /**
     * Supprime un club et toutes ses associations
     * 
     * @param int $clubId L'ID du club à supprimer
     * @return bool true si la suppression a réussi
     * @throws Exception si une erreur survient pendant la suppression
     */
    public function deleteClub($clubId)
    {
        try {
            $this->db->beginTransaction();

            // 1. Vérifier si le club existe
            $club = $this->db->fetchOne("SELECT numClub FROM Club WHERE numClub = ?", [$clubId]);
            if (!$club) {
                throw new Exception("Club introuvable");
            }

            try {
                // 2. Supprimer d'abord les participations aux concours
                $this->db->query(
                    "DELETE FROM ClubParticipeConcours WHERE numClub = ?",
                    [$clubId]
                );
                error_log("ClubParticipeConcours supprimé pour le club " . $clubId);

                // 3. Supprimer les associations directeur-club
                $this->db->query(
                    "DELETE FROM ClubDirecteur WHERE numClub = ?",
                    [$clubId]
                );
                error_log("ClubDirecteur supprimé pour le club " . $clubId);

                // 4. Mettre à jour les utilisateurs pour les désaffecter du club
                $this->db->query(
                    "UPDATE Utilisateur SET numClub = NULL WHERE numClub = ?",
                    [$clubId]
                );
                error_log("Utilisateurs désaffectés du club " . $clubId);

                // 5. Finalement, supprimer le club
                $this->db->query(
                    "DELETE FROM Club WHERE numClub = ?",
                    [$clubId]
                );
                error_log("Club " . $clubId . " supprimé avec succès");

                $this->db->commit();
                return true;

            } catch (Exception $e) {
                error_log("Erreur détaillée lors de la suppression du club " . $clubId . ": " . $e->getMessage());
                throw $e;
            }

        } catch (Exception $e) {
            $this->db->rollBack();
            error_log("Erreur complète lors de la suppression du club: " . $e->getMessage());
            throw new Exception("Impossible de supprimer le club et ses associations. Erreur: " . $e->getMessage());
        }
    }

    /**
     * ======= MÉTHODES STATISTIQUES =======
     */

    /**
     * ======= MÉTHODES UTILITAIRES =======
     */

    public function beginTransaction()
    {
        return $this->db->beginTransaction();
    }

    public function commit()
    {
        return $this->db->commit();
    }

    public function rollBack()
    {
        return $this->db->rollBack();
    }


    public function getAllUsersWithDetails()
{
    $sql = "SELECT u.*, 
            c.nomClub,
            CASE 
                WHEN p.numPresident IS NOT NULL THEN 'Président'
                WHEN a.numAdmin IS NOT NULL THEN 'Administrateur'
                WHEN d.numDirecteur IS NOT NULL THEN 'Directeur'
                WHEN comp.numCompetiteur IS NOT NULL THEN 'Compétiteur'
                WHEN ev.numEvaluateur IS NOT NULL THEN 'Évaluateur'
                ELSE 'Membre'
            END as role
            FROM Utilisateur u
            LEFT JOIN Club c ON u.numClub = c.numClub
            LEFT JOIN President p ON u.numUtilisateur = p.numPresident
            LEFT JOIN Administrateur a ON u.numUtilisateur = a.numAdmin
            LEFT JOIN Directeur d ON u.numUtilisateur = d.numDirecteur
            LEFT JOIN Competiteur comp ON u.numUtilisateur = comp.numCompetiteur
            LEFT JOIN Evaluateur ev ON u.numUtilisateur = ev.numEvaluateur
            ORDER BY u.nom, u.prenom";

    return $this->db->fetchAll($sql);
}

    public function getAllContestsWithDetails()
    {
        $sql = "SELECT c.*, 
                    COUNT(DISTINCT cpc.numCompetiteur) as nombreParticipants,
                    COUNT(DISTINCT d.numDessin) as nombreDessins,
                    AVG(e.note) as moyenneNotes
                FROM Concours c
                LEFT JOIN CompetiteurParticipeConcours cpc ON c.numConcours = cpc.numConcours
                LEFT JOIN Dessin d ON c.numConcours = d.numConcours
                LEFT JOIN Evaluation e ON d.numDessin = e.numDessin
                GROUP BY c.numConcours
                ORDER BY c.dateDebut DESC";

        return $this->db->fetchAll($sql);
    }

    public function addUser(array $data)
{
    try {
        $sql = "SELECT MAX(numUtilisateur) as maxNum FROM Utilisateur";
        $result = $this->db->fetchOne($sql);
        $newNumUtilisateur = ($result['maxNum'] ?? 0) + 1;

        $sql = "INSERT INTO Utilisateur (numUtilisateur, nom, prenom, adresse, login, 
            motDePasse, numClub, dateNaissance) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $this->db->query($sql, [
            $newNumUtilisateur,
            $data['nom'],
            $data['prenom'],
            $data['adresse'],
            $data['login'],
            password_hash($data['motDePasse'], PASSWORD_DEFAULT),
            $data['numClub'] ?: null,
            $data['dateNaissance']
        ]);

        return $newNumUtilisateur;
    } catch (Exception $e) {
        error_log("Erreur lors de l'ajout de l'utilisateur : " . $e->getMessage());
        throw new Exception("Impossible d'ajouter l'utilisateur");
    }
}

public function getCompetitorsByContestYear($year)
{
    $sql = "SELECT
                u.nom AS CompetiteurNom,
                u.adresse AS CompetiteurAdresse,
                TIMESTAMPDIFF(YEAR, u.dateNaissance, CURDATE()) AS Age,
                c.theme AS ConcoursTheme,
                c.dateDebut AS ConcoursDateDebut,
                c.dateFin AS ConcoursDateFin,
                cl.nomClub AS ClubNom,
                cl.departement AS ClubDepartement,
                cl.region AS ClubRegion
            FROM Competiteur comp
            JOIN Utilisateur u ON comp.numCompetiteur = u.numUtilisateur
            JOIN Dessin d ON comp.numCompetiteur = d.numCompetiteur
            JOIN Concours c ON d.numConcours = c.numConcours
            JOIN Club cl ON u.numClub = cl.numClub
            WHERE YEAR(c.dateDebut) = ?";

    return $this->db->fetchAll($sql, [$year]);
}

    public function getDistinctContestYears()
    {
        $sql = "SELECT DISTINCT YEAR(dateDebut) AS year FROM Concours ORDER BY year DESC";
        return $this->db->fetchAll($sql);
    }

    public function getDistinctEvaluatedYears()
    {
        $sql = "SELECT DISTINCT YEAR(e.dateEvaluation) AS year FROM Evaluation e ORDER BY year DESC";
        return $this->db->fetchAll($sql);
    }

    public function getEvaluatedDrawingsByYear($year)
    {
        $sql = "SELECT
                    d.numDessin,
                    e.note,
                    u.nom AS CompetiteurNom,
                    c.theme AS ConcoursTheme
                FROM
                    Dessin d
                JOIN
                    Evaluation e ON d.numDessin = e.numDessin
                JOIN
                    Competiteur comp ON d.numCompetiteur = comp.numCompetiteur
                JOIN
                    Utilisateur u ON comp.numCompetiteur = u.numUtilisateur
                JOIN
                    Concours c ON d.numConcours = c.numConcours
                WHERE
                    YEAR(e.dateEvaluation) = ?
                ORDER BY
                    e.note ASC";

        return $this->db->fetchAll($sql, [$year]);
    }

    public function getEvaluatedDrawingsReport($filters = [])
{
    $baseSql = "SELECT 
        c.numConcours AS contest_number,
        YEAR(d.dateRemise) AS contest_year,
        c.theme AS contest_description,
        CONCAT(u.prenom, ' ', u.nom) AS competitor_name,
        d.numDessin AS drawing_number,
        d.commentaire AS drawing_comment,
        e.note AS evaluation_note,
        e.commentaire AS evaluation_comment,
        CONCAT(ue.prenom, ' ', ue.nom) AS evaluator_name
    FROM Dessin d
    JOIN Evaluation e ON e.numDessin = d.numDessin
    JOIN Concours c ON c.numConcours = d.numConcours
    JOIN Competiteur comp ON d.numCompetiteur = comp.numCompetiteur
    JOIN Utilisateur u ON comp.numCompetiteur = u.numUtilisateur
    JOIN Evaluateur ev ON e.numEvaluateur = ev.numEvaluateur
    JOIN Utilisateur ue ON ev.numEvaluateur = ue.numUtilisateur";

        $where = [];
        $params = [];
        $orderBy = "d.dateRemise DESC";

        // Filtre année
        if (!empty($filters['year'])) {
            $where[] = "YEAR(d.dateRemise) = ?";
            $params[] = $filters['year'];
        }

        // Filtre note minimale
        if (!empty($filters['min_note'])) {
            $where[] = "e.note >= ?";
            $params[] = (float) $filters['min_note'];
        }

        // Filtre compétiteur
        if (!empty($filters['competitor'])) {
            $where[] = "CONCAT(u.prenom, ' ', u.nom) LIKE ?";
            $params[] = '%' . $filters['competitor'] . '%';
        }

        // Filtre thème concours
        if (!empty($filters['contest_theme'])) {
            $where[] = "c.theme = ?";
            $params[] = $filters['contest_theme'];
        }

        // Gestion du tri
        switch ($filters['sort'] ?? '') {
            case 'contest_number_asc':
                $orderBy = "c.numConcours ASC";
                break;
            case 'note_desc':
                $orderBy = "e.note DESC";
                break;
            case 'note_asc':
                $orderBy = "e.note ASC";
                break;
        }

        // Construction finale de la requête
        if (!empty($where)) {
            $baseSql .= " WHERE " . implode(" AND ", $where);
        }

        $baseSql .= " ORDER BY " . $orderBy;

        return $this->db->fetchAll($baseSql, $params);
    }

    public function getDistinctContestYearsWithEvaluations()
    {
        $sql = "SELECT DISTINCT YEAR(c.dateDebut) AS year 
            FROM Concours c
            INNER JOIN Dessin d ON c.numConcours = d.numConcours
            INNER JOIN Evaluation e ON d.numDessin = e.numDessin
            ORDER BY year DESC";

        return $this->db->fetchAll($sql);
    }

    public function getAllEvaluatorsWithDetails()
{
    $sql = "SELECT DISTINCT 
                CONCAT(u.prenom, ' ', u.nom) AS name,
                ev.numEvaluateur AS id
            FROM Evaluateur ev
            JOIN Utilisateur u ON ev.numEvaluateur = u.numUtilisateur
            ORDER BY name ASC";
    
    return $this->db->fetchAll($sql);
}

    /**
     * ======= MÉTHODES SPÉCIFIQUES COMPÉTITEURS =======
     */

    public function getCompetitorsInAllContests()
    {
        $sql = "SELECT 
                 u.nom,
                 u.prenom,
                 TIMESTAMPDIFF(YEAR, u.dateNaissance, CURDATE()) AS age
             FROM Utilisateur u
             INNER JOIN Competiteur c ON u.numUtilisateur = c.numCompetiteur
             WHERE (
                 SELECT COUNT(DISTINCT cpc.numConcours) 
                 FROM CompetiteurParticipeConcours cpc 
                 WHERE cpc.numCompetiteur = c.numCompetiteur
             ) = (
                 SELECT COUNT(*) 
                 FROM Concours
             )
             ORDER BY age ASC";

        return $this->db->fetchAll($sql);
    }

    public function getTotalContestsCount()
    {
        $sql = "SELECT COUNT(*) as total FROM Concours";
        return $this->db->fetchOne($sql)['total'];
    }

    public function getAllRegionsByScore()
    {
        $sql = "SELECT 
                 cl.region,
                 ROUND(AVG(e.note), 2) as moyenne_notes,
                 COUNT(DISTINCT e.numDessin) as nombre_dessins
             FROM Evaluation e
             JOIN Dessin d ON e.numDessin = d.numDessin
             JOIN Competiteur c ON d.numCompetiteur = c.numCompetiteur
             JOIN Utilisateur u ON c.numCompetiteur = u.numUtilisateur
             JOIN Club cl ON u.numClub = cl.numClub
             GROUP BY cl.region
             ORDER BY moyenne_notes DESC";

        return $this->db->fetchAll($sql);
    }

    public function getTopArtists()
{
    $sql = "SELECT 
                u.numUtilisateur,
                u.nom,
                u.prenom,
                d.numDessin,
                ROUND(AVG(e.note), 2) as moyenne
            FROM Utilisateur u
            JOIN Competiteur comp ON u.numUtilisateur = comp.numCompetiteur
            JOIN Dessin d ON comp.numCompetiteur = d.numCompetiteur
            JOIN Evaluation e ON d.numDessin = e.numDessin
            GROUP BY d.numDessin
            HAVING moyenne > 18
            ORDER BY moyenne DESC";

    return $this->db->fetchAll($sql);
}

public function getTopCompetitorsInActiveClubs()
{
    $sql = "SELECT 
                u.nom AS nom_competiteur,
                u.prenom AS prenom_competiteur,
                cl.nomClub AS nom_club,
                c.theme AS dernier_concours,
                YEAR(c.dateDebut) AS annee_victoire,
                ROUND(AVG(e.note), 2) AS note_moyenne
            FROM Competiteur comp
            JOIN Utilisateur u ON comp.numCompetiteur = u.numUtilisateur
            JOIN Club cl ON u.numClub = cl.numClub
            JOIN Dessin d ON comp.numCompetiteur = d.numCompetiteur
            JOIN Concours c ON d.numConcours = c.numConcours
            JOIN Evaluation e ON d.numDessin = e.numDessin
            JOIN ClubParticipeConcours cpc ON cl.numClub = cpc.numClub
            WHERE d.classement = 1
            AND cl.numClub IN (
                SELECT numClub 
                FROM ClubParticipeConcours 
                GROUP BY numClub 
                HAVING COUNT(numConcours) > (
                    SELECT AVG(participation) 
                    FROM (
                        SELECT COUNT(numConcours) AS participation 
                        FROM ClubParticipeConcours 
                        GROUP BY numClub
                    ) AS stats
                )
            )
            GROUP BY u.numUtilisateur, cl.numClub, c.numConcours
            ORDER BY u.nom ASC, annee_victoire DESC";

    return $this->db->fetchAll($sql);
}

public function getClubContestsBySeason($clubId, $season)
{
    try {
        $sql = "SELECT 
                c.numConcours AS contest_id,
                c.theme AS theme,
                c.dateDebut AS start_date,
                c.dateFin AS end_date,
                c.etat AS state,
                c.saison AS full_season,
                COUNT(DISTINCT cp.numClub) AS total_clubs,
                (
                    SELECT COUNT(DISTINCT comp.numCompetiteur)
                    FROM CompetiteurParticipeConcours comp
                    WHERE comp.numConcours = c.numConcours
                ) AS total_competitors
            FROM ClubParticipeConcours cp
            JOIN Concours c ON cp.numConcours = c.numConcours
            JOIN Club cl ON cp.numClub = cl.numClub
            WHERE c.saison LIKE CONCAT(?, '%')
            AND cl.numClub = ?
            GROUP BY c.numConcours, c.theme, c.dateDebut, c.dateFin, c.etat, c.saison
            ORDER BY c.dateDebut DESC";

        return $this->db->fetchAll($sql, [$season, $clubId]);
    } catch (Exception $e) {
        error_log("Erreur dans getClubContestsBySeason: " . $e->getMessage());
        throw new Exception("Erreur lors de la récupération des concours");
    }
}

public function getClubIdFromUser($userId)
{
    $sql = "SELECT numClub FROM Utilisateur WHERE numUtilisateur = ?";
    $result = $this->db->fetchOne($sql, [$userId]);
    return $result['numClub'] ?? null;

}
}

