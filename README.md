# Projet Concours de Dessins
> Application de gestion de concours de dessins avec interface web et base de données

## 🛠 Prérequis
- Docker
- Docker Compose
- Git

## 🚀 Installation

1. Clonez le repository
```bash
git clone (repo)
cd projet-bdd-s07
```

2. Lancez l'environnement Docker
```bash
cd docker
docker-compose up -d
```

## 📊 Accès aux services

### Base de données (PHPMyAdmin)
- URL : `http://pma.azure.dlnntheo.fr`
- Base de données : `db`
- Identifiants :
  - Utilisateur : `root`
  - Mot de passe : `rootpassword`

### Application Web déjà en service 
- URL : `http://app.azure.dlnntheo.fr:9091/public/dashboard.php`

## 📁 Structure du Projet

```
.
├── Newgenerate/          # Scripts de génération de données
├── SQL/                  # Fichiers SQL
│   ├── creationConcoursDessins.sql
│   ├── database_queries.sql
│   └── insertionConcoursDessins.sql
├── Schema/               # Schémas de la base de données
├── docker/              # Configuration Docker
│   ├── Dockerfile
│   ├── compose.yml
│   └── web/            # Application Web
└── web/                # Sources de l'application
    ├── assets/         # Ressources statiques (CSS, JS)
    ├── config/         # Configuration de l'application
    ├── includes/       # Composants PHP
    └── public/         # Point d'entrée de l'application
```

## 🔧 Configuration

### Configuration Docker
Le projet utilise Docker Compose pour orchestrer les services suivants :
- PHP-Apache
- MySQL
- PHPMyAdmin

### Base de données
1. Initialisation de la base de données :
```bash
# Se connecter au conteneur MySQL
docker exec -it [container_mysql_id] bash

# Importer le schéma
mysql -u root -p db < /SQL/creationConcoursDessins.sql

# Importer les données
mysql -u root -p db < /SQL/insertionConcoursDessins.sql
```

## 🔐 Sécurité
- Les identifiants par défaut sont fournis uniquement pour le développement
- Il est recommandé de changer les mots de passe en production

## 📌 Notes techniques

### Configuration des ports
- L'application web fonctionne sur le port 9091
- En raison des limitations de l'environnement de déploiement Azure :
  - Le port 9091 a dû être utilisé car les ports standards (80, 443, 3000) étaient déjà occupés
  - La configuration NPM n'a pas pu être modifiée pour utiliser un autre port
  - Les tentatives de modification via `package.json` et les variables d'environnement n'ont pas abouti

### Contraintes de déploiement
- La structure URL nécessite l'inclusion de `/public` dans le chemin
- Le serveur Apache n'a pas pu être configuré pour rediriger automatiquement vers le dossier public
- Solution temporaire : accès direct via l'URL complète `http://app.azure.dlnntheo.fr:9091/public/dashboard.php`

### Améliorations futures possibles
- Implémentation d'une redirection automatique
- Configuration d'un reverse proxy pour gérer les ports de manière transparente
- Optimisation de la structure des dossiers pour éviter le `/public` dans l'URL

## 🤝 Contribution
1. Fork le projet
2. Créez votre branche (`git checkout -b feature/AmazingFeature`)
3. Commit vos changements (`git commit -m 'Add some AmazingFeature'`)
4. Push vers la branche (`git push origin feature/AmazingFeature`)
5. Ouvrez une Pull Request

## 📝 Licence

## 👥 Auteurs
- AMIAUD Antoine
- BABIN Nolan
- DELANNOY Théo 
- DASSOUNDO Sergio 