-- Suppression des tables dans l'ordre (des plus dépendantes aux moins dépendantes)
DROP TABLE IF EXISTS Evaluation;
DROP TABLE IF EXISTS Dessin;
DROP TABLE IF EXISTS Jury;
DROP TABLE IF EXISTS Evaluateur;
DROP TABLE IF EXISTS CompetiteurParticipeConcours;
DROP TABLE IF EXISTS Competiteur;
DROP TABLE IF EXISTS ClubParticipeConcours;
DROP TABLE IF EXISTS ClubDirecteur;
DROP TABLE IF EXISTS Concours;
DROP TABLE IF EXISTS Directeur;
DROP TABLE IF EXISTS President;
DROP TABLE IF EXISTS Administrateur;
DROP TABLE IF EXISTS Utilisateur;
DROP TABLE IF EXISTS Club;

-- Table Club
CREATE TABLE Club (
    numClub INT PRIMARY KEY,
    nomClub VARCHAR(100),
    adresse VARCHAR(200),
    numTelephone VARCHAR(20),
    nombreAdherents INT,
    ville VARCHAR(100),
    departement VARCHAR(100),
    region VARCHAR(100)
);

-- Table Utilisateur
CREATE TABLE Utilisateur (
    numUtilisateur INT PRIMARY KEY,
    nom VARCHAR(100),
    prenom VARCHAR(100),
    adresse VARCHAR(200),
    login VARCHAR(50),
    motDePasse VARCHAR(100),
    numClub INT,
    dateNaissance DATE,
    FOREIGN KEY (numClub) REFERENCES Club(numClub)
);

-- Table Compétiteur
CREATE TABLE Competiteur (
    numCompetiteur INT PRIMARY KEY,
    datePremiereParticipation DATE,
    FOREIGN KEY (numCompetiteur) REFERENCES Utilisateur(numUtilisateur)
);

-- Table Evaluateur
CREATE TABLE Evaluateur (
    numEvaluateur INT PRIMARY KEY,
    specialite VARCHAR(100),
    FOREIGN KEY (numEvaluateur) REFERENCES Utilisateur(numUtilisateur)
);

-- Table Président
CREATE TABLE President (
    numPresident INT PRIMARY KEY,
    Prime DECIMAL(10,2),
    FOREIGN KEY (numPresident) REFERENCES Utilisateur(numUtilisateur)
);

-- Table Administrateur
CREATE TABLE Administrateur (
    numAdmin INT PRIMARY KEY,
    dateDebut DATE,
    FOREIGN KEY (numAdmin) REFERENCES Utilisateur(numUtilisateur)
);

-- Table Directeur
CREATE TABLE Directeur (
    numDirecteur INT PRIMARY KEY,
    dateDebut DATE,
    FOREIGN KEY (numDirecteur) REFERENCES Utilisateur(numUtilisateur)
);

-- Table ClubDirecteur
CREATE TABLE ClubDirecteur (
    numClub INT,
    numDirecteur INT,
    PRIMARY KEY (numClub, numDirecteur),
    FOREIGN KEY (numClub) REFERENCES Club(numClub),
    FOREIGN KEY (numDirecteur) REFERENCES Directeur(numDirecteur)
);

-- Table Concours
CREATE TABLE Concours (
    numConcours INT PRIMARY KEY,
    theme VARCHAR(100),
    dateDebut DATE,
    dateFin DATE,
    etat ENUM('pas commencé', 'en cours', 'terminé', 'résultat', 'évalué'),
    saison VARCHAR(50)
);

-- Table ClubParticipeConcours
CREATE TABLE ClubParticipeConcours (
    numClub INT,
    numConcours INT,
    PRIMARY KEY (numClub, numConcours),
    FOREIGN KEY (numClub) REFERENCES Club(numClub),
    FOREIGN KEY (numConcours) REFERENCES Concours(numConcours)
);

-- Table CompétiteurParticipeConcours
CREATE TABLE CompetiteurParticipeConcours (
    numCompetiteur INT,
    numConcours INT,
    PRIMARY KEY (numCompetiteur, numConcours),
    FOREIGN KEY (numCompetiteur) REFERENCES Competiteur(numCompetiteur),
    FOREIGN KEY (numConcours) REFERENCES Concours(numConcours)
);

-- Table Jury
CREATE TABLE Jury (
    numEvaluateur INT,
    numConcour INT,
    PRIMARY KEY (numEvaluateur, numConcour),
    FOREIGN KEY (numConcour) REFERENCES Concours(numConcours),
    FOREIGN KEY (numEvaluateur) REFERENCES Evaluateur(numEvaluateur)
);

-- Table Dessin
CREATE TABLE Dessin (
    numDessin INT PRIMARY KEY,
    commentaire TEXT,
    classement INT,
    dateRemise DATE,
    numConcours INT,
    numCompetiteur INT,
    FOREIGN KEY (numConcours) REFERENCES Concours(numConcours),
    FOREIGN KEY (numCompetiteur) REFERENCES Competiteur(numCompetiteur)
);

-- Table Evaluation
CREATE TABLE Evaluation (
    dateEvaluation DATE,
    note DECIMAL(4,2),
    commentaire TEXT NOT NULL,
    numEvaluateur INT,
    numDessin INT,
    PRIMARY KEY (numEvaluateur, numDessin),
    FOREIGN KEY (numEvaluateur) REFERENCES Evaluateur(numEvaluateur),
    FOREIGN KEY (numDessin) REFERENCES Dessin(numDessin)
);
