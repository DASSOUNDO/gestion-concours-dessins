-- Insertion des Clubs
INSERT INTO Club VALUES
(1, 'Art & Passion', '15 rue des Artistes', '0123456789', 120, 'Paris', 'Paris', 'Île-de-France'),
(2, 'Dessin Plus', '45 avenue des Peintres', '0234567891', 85, 'Lyon', 'Rhône', 'Auvergne-Rhône-Alpes'),
(3, 'CreativLab', '8 place de la Création', '0345678912', 95, 'Bordeaux', 'Gironde', 'Nouvelle-Aquitaine'),
(4, 'Atelier des Arts', '23 rue de la Palette', '0456789123', 75, 'Marseille', 'Bouches-du-Rhône', 'Provence-Alpes-Côte d\'Azur'),
(5, 'Studio Créatif', '12 boulevard des Crayons', '0567891234', 110, 'Lille', 'Nord', 'Hauts-de-France'),
(6, 'Arts en Vue', '34 rue des Beaux-Arts', '0678912345', 150, 'Toulouse', 'Haute-Garonne', 'Occitanie'),
(7, 'Pinceaux d\'Or', '12 place de la Culture', '0789123456', 95, 'Nantes', 'Loire-Atlantique', 'Pays de la Loire'),
(8, 'Atelier Moderne', '67 avenue des Arts', '0891234567', 130, 'Strasbourg', 'Bas-Rhin', 'Grand Est'),
(9, 'Studio Expression', '89 rue de la Création', '0912345678', 85, 'Rennes', 'Ille-et-Vilaine', 'Bretagne'),
(10, 'L\'Art en Mouvement', '23 boulevard Artistique', '0123456789', 110, 'Montpellier', 'Hérault', 'Occitanie'),
(11, 'Créa-Plus', '45 rue de l\'Innovation', '0234567891', 75, 'Nice', 'Alpes-Maritimes', 'Provence-Alpes-Côte d\'Azur'),
(12, 'Visual Arts Club', '78 avenue des Créateurs', '0345678912', 120, 'Grenoble', 'Isère', 'Auvergne-Rhône-Alpes');

-- Insertion des Utilisateurs
INSERT INTO Utilisateur VALUES
-- Administrateurs et Direction
(101, 'Dubois', 'Marie', '23 rue du Commerce, Paris', 'mdubois', '$2y$12$QHJNJmJMidceN9N3j3cQx.8kYIUSgS..6iMeUGhjB4vzojVDyNs0C', 1, '1980-05-15'),
(102, 'Martin', 'Jean', '45 avenue Victor Hugo, Paris', 'jmartin', '$2y$12$QHJNJmJMidceN9N3j3cQx.8kYIUSgS..6iMeUGhjB4vzojVDyNs0C', 1, '1975-03-22'),
(103, 'Petit', 'Sophie', '12 rue des Lilas, Paris', 'spetit', '$2y$12$QHJNJmJMidceN9N3j3cQx.8kYIUSgS..6iMeUGhjB4vzojVDyNs0C', 1, '1990-11-30'),
(104, 'Bernard', 'Lucas', '78 rue Garibaldi, Lyon', 'lbernard', '$2y$12$QHJNJmJMidceN9N3j3cQx.8kYIUSgS..6iMeUGhjB4vzojVDyNs0C', 2, '1982-07-14'),
(105, 'Thomas', 'Emma', '34 rue de la République, Lyon', 'ethomas', '$2y$12$QHJNJmJMidceN9N3j3cQx.8kYIUSgS..6iMeUGhjB4vzojVDyNs0C', 2, '1988-09-03'),
(106, 'Robert', 'Alexandre', '56 cours Portal, Bordeaux', 'arobert', '$2y$12$QHJNJmJMidceN9N3j3cQx.8kYIUSgS..6iMeUGhjB4vzojVDyNs0C', 3, '1985-12-25'),
(107, 'Richard', 'Claire', '89 rue Fondaudège, Bordeaux', 'crichard', '$2y$12$QHJNJmJMidceN9N3j3cQx.8kYIUSgS..6iMeUGhjB4vzojVDyNs0C', 3, '1979-04-18'),
(108, 'Dupont', 'Marc', '45 rue de la Paix, Toulouse', 'mdupont', '$2y$12$hash', 6, '1983-06-15'),
(109, 'Martin', 'Alice', '23 avenue des Fleurs, Nantes', 'amartin', '$2y$12$hash', 7, '1985-09-22'),
(110, 'Bernard', 'Thomas', '67 rue du Commerce, Strasbourg', 'tbernard', '$2y$12$hash', 8, '1980-12-10'),

-- Évaluateurs
(301, 'Lefevre', 'Paul', '67 rue Saint-Honoré, Paris', 'plefevre', '$2y$12$QHJNJmJMidceN9N3j3cQx.8kYIUSgS..6iMeUGhjB4vzojVDyNs0C', 1, '1972-08-20'),
(302, 'Roux', 'Marie', '34 rue de la Bourse, Lyon', 'mroux', '$2y$12$QHJNJmJMidceN9N3j3cQx.8kYIUSgS..6iMeUGhjB4vzojVDyNs0C', 2, '1968-11-15'),
(303, 'Morel', 'Jean', '45 cours Alsace-Lorraine, Bordeaux', 'jmorel', '$2y$12$QHJNJmJMidceN9N3j3cQx.8kYIUSgS..6iMeUGhjB4vzojVDyNs0C', 3, '1975-06-30'),
(304, 'Fournier', 'Alice', '23 rue Paradis, Marseille', 'afournier', '$2y$12$QHJNJmJMidceN9N3j3cQx.8kYIUSgS..6iMeUGhjB4vzojVDyNs0C', 4, '1970-03-25'),
(305, 'Girard', 'Michel', '89 rue Nationale, Lille', 'mgirard', '$2y$12$QHJNJmJMidceN9N3j3cQx.8kYIUSgS..6iMeUGhjB4vzojVDyNs0C', 5, '1973-09-12'),
(306, 'Lambert', 'Sophie', '34 rue de la République, Montpellier', 'slambert', '$2y$12$hash', 10, '1975-03-18'),
(307, 'Dubois', 'Pierre', '78 avenue Gambetta, Nice', 'pdubois', '$2y$12$hash', 11, '1978-07-25'),
(308, 'Moreau', 'Claire', '56 boulevard Victor Hugo, Grenoble', 'cmoreau', '$2y$12$hash', 12, '1982-11-30'),

-- Compétiteurs Club 1
(201, 'Leroy', 'Paul', '34 rue du Louvre, Paris', 'pleroy', '$2y$12$QHJNJmJMidceN9N3j3cQx.8kYIUSgS..6iMeUGhjB4vzojVDyNs0C', 1, '1995-08-12'),
(202, 'Moreau', 'Julie', '67 rue de Rivoli, Paris', 'jmoreau', '$2y$12$QHJNJmJMidceN9N3j3cQx.8kYIUSgS..6iMeUGhjB4vzojVDyNs0C', 1, '1993-04-25'),
(203, 'Lambert', 'Hugo', '12 rue Montmartre, Paris', 'hlambert', '$2y$12$QHJNJmJMidceN9N3j3cQx.8kYIUSgS..6iMeUGhjB4vzojVDyNs0C', 1, '1997-11-08'),
(204, 'Durand', 'Sophie', '89 rue Saint-Denis, Paris', 'sdurand', '$2y$12$QHJNJmJMidceN9N3j3cQx.8kYIUSgS..6iMeUGhjB4vzojVDyNs0C', 1, '1994-06-15'),

-- Compétiteurs Club 2
(205, 'Roux', 'Emma', '23 rue Garibaldi, Lyon', 'eroux', '$2y$12$QHJNJmJMidceN9N3j3cQx.8kYIUSgS..6iMeUGhjB4vzojVDyNs0C', 2, '1996-09-22'),
(206, 'Bonnet', 'Louis', '45 rue de la Barre, Lyon', 'lbonnet', '$2y$12$QHJNJmJMidceN9N3j3cQx.8kYIUSgS..6iMeUGhjB4vzojVDyNs0C', 2, '1992-03-30'),
(207, 'Dupuis', 'Sarah', '89 rue de la République, Lyon', 'sdupuis', '$2y$12$QHJNJmJMidceN9N3j3cQx.8kYIUSgS..6iMeUGhjB4vzojVDyNs0C', 2, '1998-07-11'),

-- Compétiteurs Club 3
(208, 'Garcia', 'Thomas', '56 cours Pasteur, Bordeaux', 'tgarcia', '$2y$12$QHJNJmJMidceN9N3j3cQx.8kYIUSgS..6iMeUGhjB4vzojVDyNs0C', 3, '1991-12-05'),
(209, 'Michel', 'Léa', '78 rue Sainte-Catherine, Bordeaux', 'lmichel', '$2y$12$QHJNJmJMidceN9N3j3cQx.8kYIUSgS..6iMeUGhjB4vzojVDyNs0C', 3, '1993-10-18'),
(210, 'Simon', 'Nicolas', '34 cours de l Intendance, Bordeaux', 'nsimon', '$2y$12$QHJNJmJMidceN9N3j3cQx.8kYIUSgS..6iMeUGhjB4vzojVDyNs0C', 3, '1995-02-28'),

-- Compétiteurs Club 4
(211, 'Laurent', 'Marine', '45 rue Paradis, Marseille', 'mlaurent', '$2y$12$QHJNJmJMidceN9N3j3cQx.8kYIUSgS..6iMeUGhjB4vzojVDyNs0C', 4, '1997-05-14'),
(212, 'Girard', 'Antoine', '67 rue de Rome, Marseille', 'agirard', '$2y$12$QHJNJmJMidceN9N3j3cQx.8kYIUSgS..6iMeUGhjB4vzojVDyNs0C', 4, '1994-08-23'),

-- Compétiteurs Club 5
(213, 'Blanc', 'Camille', '23 rue Nationale, Lille', 'cblanc', '$2y$12$QHJNJmJMidceN9N3j3cQx.8kYIUSgS..6iMeUGhjB4vzojVDyNs0C', 5, '1996-11-09'),
(214, 'Rousseau', 'Victor', '78 rue de la Clef, Lille', 'vrousseau', '$2y$12$QHJNJmJMidceN9N3j3cQx.8kYIUSgS..6iMeUGhjB4vzojVDyNs0C', 5, '1993-01-17'),

-- Compétiteurs Club 6
(215, 'Leroy', 'Antoine', '90 rue des Arts, Dijon', 'aleroy', '$2y$12$hash', 6, '1995-04-12'),
(216, 'Roux', 'Marie', '12 place du Marché, Angers', 'mroux', '$2y$12$hash', 6, '1997-08-05'),
(217, 'Simon', 'Lucas', '45 rue de la Gare, Le Havre', 'lsimon', '$2y$12$hash', 6, '1994-12-20'),

-- Compétiteurs Club 7
(218, 'Girard', 'Emma', '67 avenue de la Liberté, Reims', 'egirard', '$2y$12$hash', 7, '1996-02-15'),
(219, 'Michel', 'Hugo', '23 rue des Lilas, Saint-Étienne', 'hmichel', '$2y$12$hash', 7, '1993-06-28'),
(220, 'Robert', 'Léa', '89 boulevard des Platanes, Toulon', 'lrobert', '$2y$12$hash', 7, '1998-10-03');

-- Insertion des Directeurs
INSERT INTO Directeur VALUES
(101, '2020-01-01'),  -- Marie Dubois
(104, '2019-06-15'),  -- Lucas Bernard
(106, '2021-03-01'),  -- Alexandre Robert
(107, '2021-09-01'),  -- Claire Richard
(105, '2022-01-01'),  -- Emma Thomas
(301, '2022-01-01'), -- Directeur du Club 1
(302, '2022-02-01'), -- Directeur du Club 2
(303, '2022-03-01'), -- Directeur du Club 3
(304, '2022-04-01'), -- Directeur du Club 4
(305, '2022-05-01'); -- Directeur du Club 5

-- Association ClubDirecteur
INSERT INTO ClubDirecteur VALUES
(1, 101),  -- Marie Dubois dirige Art & Passion
(2, 104),  -- Lucas Bernard dirige Dessin Plus
(3, 106),  -- Alexandre Robert dirige CreativLab
(4, 107),  -- Claire Richard dirige Atelier des Arts
(5, 105),  -- Emma Thomas dirige Studio Créatif
(6, 301),
(7, 302),
(8, 303),
(9, 304),
(10, 305);

-- Insertion des Présidents
INSERT INTO President VALUES
(102, 1500.00),  -- Jean Martin
(201, 2000.00), -- Président du Concours 1
(202, 2100.00), -- Président du Concours 2
(203, 1900.00), -- Président du Concours 3
(204, 2200.00), -- Président du Concours 4
(205, 2300.00); -- Président du Concours 5

-- Insertion des Administrateurs
INSERT INTO Administrateur VALUES
(103, '2021-01-01'),  -- Sophie Petit
(105, '2021-01-01'),  -- Emma Thomas
(107, '2021-01-01');  -- Claire Richard

-- Insertion des Evaluateurs
INSERT INTO Evaluateur VALUES
(301, 'Peinture Classique'),
(302, 'Art Contemporain'),
(303, 'Techniques Mixtes'),
(304, 'Art Digital'),
(305, 'Illustration'),
(306, 'Art Contemporain'),
(307, 'Peinture Moderne'),
(308, 'Arts Numériques');

-- Insertion des Compétiteurs
INSERT INTO Competiteur VALUES
(201, '2020-03-15'),
(202, '2020-05-20'),
(203, '2020-07-10'),
(204, '2020-09-05'),
(205, '2021-01-12'),
(206, '2021-03-18'),
(207, '2021-05-22'),
(208, '2021-07-30'),
(209, '2021-09-15'),
(210, '2021-11-20'),
(211, '2022-01-25'),
(212, '2022-03-08'),
(213, '2022-05-14'),
(214, '2022-07-19'),
(215, '2017-02-10'),
(216, '2017-05-15'),
(217, '2017-08-20'),
(218, '2018-01-25'),
(219, '2018-04-30'),
(220, '2018-07-05');

-- Insertion des Concours
INSERT INTO Concours VALUES
(1, 'Nature Morte', '2023-01-01', '2023-02-28', 'évalué', 'Hiver 2023'),
(2, 'Portrait Contemporain', '2023-04-01', '2023-05-31', 'évalué', 'Printemps 2023'),
(3, 'Paysage Urbain', '2023-07-01', '2023-08-31', 'évalué', 'Été 2023'),
(4, 'Art Digital', '2023-10-01', '2023-11-30', 'évalué', 'Automne 2023'),
(5, 'Illustration Jeunesse', '2024-01-01', '2024-02-29', 'terminé', 'Hiver 2024'),
(6, 'Abstrait', '2024-04-01', '2024-05-31', 'en cours', 'Printemps 2024'),
(7, 'Aquarelle', '2024-07-01', '2024-08-31', 'pas commencé', 'Été 2024'),
(8, 'BD & Manga', '2024-10-01', '2024-11-30', 'pas commencé', 'Automne 2024');

-- Insertion des participations des clubs aux concours
INSERT INTO ClubParticipeConcours VALUES
-- Concours 1 (Nature Morte)
(1, 1), (2, 1), (3, 1), (4, 1), (5, 1),
-- Concours 2 (Portrait Contemporain)
(1, 2), (2, 2), (3, 2), (4, 2),
-- Concours 3 (Paysage Urbain)
(1, 3), (2, 3), (5, 3),
-- Concours 4 (Art Digital)
(1, 4), (3, 4), (4, 4), (5, 4),
-- Concours 5 (Illustration Jeunesse)
(1, 5), (2, 5), (3, 5), (5, 5),
-- Concours 6 (Abstrait)
(1, 6), (2, 6), (3, 6), (4, 6), (5, 6),
-- Concours 7 (Aquarelle)
(1, 7), (2, 7), (3, 7),
-- Concours 8 (BD & Manga)
(1, 8), (3, 8), (4, 8), (5, 8);

-- Insertion des participations des compétiteurs aux concours
INSERT INTO CompetiteurParticipeConcours VALUES
-- Concours 1 (Nature Morte)
(201, 1), (202, 1), (205, 1), (208, 1), (211, 1), (213, 1),
-- Concours 2 (Portrait Contemporain)
(202, 2), (203, 2), (206, 2), (209, 2), (212, 2),
-- Concours 3 (Paysage Urbain)
(201, 3), (204, 3), (207, 3), (210, 3), (214, 3),
-- Concours 4 (Art Digital)
(203, 4), (205, 4), (208, 4), (211, 4), (213, 4),
-- Concours 5 (Illustration Jeunesse)
(202, 5), (204, 5), (206, 5), (209, 5), (212, 5), (214, 5),
-- Concours 6 (Abstrait)
(201, 6), (203, 6), (205, 6), (207, 6), (210, 6), (213, 6),
-- Concours 7 (Aquarelle)
(202, 7), (204, 7), (206, 7), (209, 7), (211, 7),
-- Concours 8 (BD & Manga)
(201, 8), (203, 8), (205, 8), (208, 8), (212, 8), (214, 8);

-- Insertion des Jurys
INSERT INTO Jury VALUES
-- Concours 1
(301, 1), (302, 1), (303, 1),
-- Concours 2
(302, 2), (303, 2), (304, 2),
-- Concours 3
(301, 3), (303, 3), (305, 3),
-- Concours 4
(302, 4), (304, 4), (305, 4),
-- Concours 5
(301, 5), (304, 5), (305, 5),
-- Concours 6
(302, 6), (303, 6), (304, 6),
-- Concours 7
(301, 7), (303, 7), (305, 7),
-- Concours 8
(302, 8), (304, 8), (305, 8);

-- Insertion des Dessins
INSERT INTO Dessin VALUES
-- Concours 1 (Nature Morte)
(401, 'Composition équilibrée, belle maîtrise des ombres', 1, '2023-02-15', 1, 201),
(402, 'Technique innovante, choix de couleurs intéressant', 2, '2023-02-16', 1, 202),
(403, 'Bonne représentation des textures', 3, '2023-02-18', 1, 205),
(404, 'Composition originale, belle profondeur', 4, '2023-02-20', 1, 208),

-- Concours 2 (Portrait Contemporain)
(405, 'Expression remarquable, technique maîtrisée', 1, '2023-04-15', 2, 202),
(406, 'Style unique, bonne capture des émotions', 2, '2023-04-18', 2, 203),
(407, 'Utilisation innovante des couleurs', 3, '2023-04-20', 2, 206),
(408, 'Portrait expressif et touchant', 4, '2023-04-22', 2, 209),

-- Concours 3 (Paysage Urbain)
(409, 'Perspective impressionnante', 1, '2023-06-15', 3, 201),
(410, 'Belle représentation de l ambiance urbaine', 2, '2023-06-18', 3, 204),
(411, 'Détails architecturaux bien rendus', 3, '2023-06-20', 3, 207),
(412, 'Composition dynamique', 4, '2023-06-22', 3, 210),

-- Concours 4 (Art Digital)
(413, 'Innovation technique remarquable', 1, '2023-08-15', 4, 203),
(414, 'Créativité dans lutilisation des outils', 2, '2023-08-18', 4, 205),
(415, 'Rendu visuel impressionnant', 3, '2023-08-20', 4, 208),
(416, 'Style unique et moderne', 4, '2023-08-22', 4, 211),

-- Concours 5 (Illustration Jeunesse)
(417, 'Histoire bien racontée visuellement', 1, '2023-10-15', 5, 202),
(418, 'Personnages expressifs et attachants', 2, '2023-10-18', 5, 204),
(419, 'Univers cohérent et coloré', 3, '2023-10-20', 5, 206),
(420, 'Style adapté au jeune public', 4, '2023-10-22', 5, 209);

-- Insertion des Évaluations
INSERT INTO Evaluation VALUES
-- Évaluations Concours 1 (Nature Morte)
('2023-02-28', 18.5, 'Excellent travail sur les ombres', 301, 401),
('2023-02-28', 17.5, 'Composition très réussie', 302, 401),
('2023-02-28', 18.0, 'Maîtrise technique évidente', 303, 401),
('2023-02-28', 17.0, 'Bonne technique, manque un peu de profondeur', 301, 402),
('2023-02-28', 16.5, 'Innovation intéressante', 302, 402),
('2023-02-28', 17.5, 'Bonnes idées créatives', 303, 402),

-- Évaluations Concours 2 (Portrait Contemporain)
('2023-04-30', 19.0, 'Portrait saisissant de réalisme', 302, 405),
('2023-04-30', 18.5, 'Expression parfaitement rendue', 303, 405),
('2023-04-30', 18.0, 'Technique très maîtrisée', 304, 405),
('2023-04-30', 17.5, 'Style personnel intéressant', 302, 406),
('2023-04-30', 18.0, 'Bonne capture des émotions', 303, 406),
('2023-04-30', 17.0, 'Approche originale', 304, 406),

-- Évaluations Concours 3 (Paysage Urbain)
('2023-06-30', 18.5, 'Perspective remarquablement exécutée', 301, 409),
('2023-06-30', 19.0, 'Maîtrise parfaite de la composition', 303, 409),
('2023-06-30', 18.0, 'Excellent rendu des détails', 305, 409),
('2023-06-30', 17.5, 'Belle atmosphère urbaine', 301, 410),
('2023-06-30', 17.0, 'Bonne technique', 303, 410),
('2023-06-30', 18.0, 'Composition équilibrée', 305, 410),

-- Évaluations Concours 4 (Art Digital)
('2023-08-31', 19.0, 'Innovation technique exceptionnelle', 302, 413),
('2023-08-31', 18.5, 'Utilisation créative des outils', 304, 413),
('2023-08-31', 18.0, 'Rendu visuel impressionnant', 305, 413),
('2023-08-31', 17.5, 'Bonne maîtrise technique', 302, 414),
('2023-08-31', 18.0, 'Créativité bien exploitée', 304, 414),
('2023-08-31', 17.0, 'Style intéressant', 305, 414),

-- Évaluations Concours 5 (Illustration Jeunesse)
('2023-10-31', 18.5, 'Narration visuelle excellente', 301, 417),
('2023-10-31', 19.0, 'Style parfaitement adapté', 304, 417),
('2023-10-31', 18.0, 'Personnages très réussis', 305, 417),
('2023-10-31', 17.5, 'Histoire bien racontée', 301, 418),
('2023-10-31', 17.0, 'Univers cohérent', 304, 418),
('2023-10-31', 18.0, 'Bonne approche du public cible', 305, 418);
