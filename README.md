# Gestion du Matériel

Application web permettant la gestion efficace du matériel, du personnel et de l'affectation des équipements au sein d'une organisation.

## 📋 Description du projet

Ce projet est conçu pour faciliter le suivi du parc informatique et du matériel professionnel. Il offre une interface d'administration claire pour visualiser des statistiques, gérer le stock des matériels, gérer le personnel (départements/services et fonctions), et affecter les équipements aux employés. Différents profils utilisateurs comme "administrateur" et "gérant de stock" permettent de délimiter l'accès aux fonctionnalités.

## ✨ Fonctionnalités clés

- **Authentification et Inscription** : Connexion sécurisée avec gestion des rôles (Administrateur, Gérant de stock).
- **Tableau de Bord** : Vue globale des indicateurs clés et statistiques du parc matériel et des employés.
- **Gestion du Matériel** : Ajout, modification, et suppression avec suivi d'état (En stock, Stock écoulé, En maintenance).
- **Gestion de l'Organigramme** : Définition des services et leurs fonctions spécifiques.
- **Gestion du Personnel** : Inscription et suivi du personnel rattaché aux différents services/fonctions.
- **Affectation de Matériel** : Remise de matériel aux membres du personnel avec date et suivi des quantités.
- **Gestion de Profil** : Modification des informations personnelles et photos de l'utilisateur connecté depuis l'interface (Settings).

## 🛠️ Technologies Utilisées

- **Frontend** : HTML5, CSS3, JavaScript, Bootstrap 5, et DataTables.
- **Backend** : PHP 8+ avec API PDO.
- **Base de Données** : MySQL.

## 🚀 Installation & Configuration

1. **Prérequis** :
   - Vous devez disposer d'un environnement de serveur local tel que [XAMPP](https://www.apachefriends.org/) ou WAMP, incluant **Apache** et **MySQL**.

2. **Dossier du projet** :
   - Placez l'intégralité du dossier `Application` dans votre répertoire de serveur web (ex: `C:\xampp\htdocs\Application`).

3. **Base de données** :
   - Ouvrez phpMyAdmin (`http://localhost/phpmyadmin`).
   - Importez le fichier script SQL fourni situé dans `DATA BASE/gestion_du_materiel.sql`. Ce script va automatiquement créer la base de données `gestion_du_materiel` et ses structures de tables avec des données d'exemple essentielles.

4. **Connexion BDD** :
   - Par défaut, le fichier `dbconnexion.php` est configuré pour se connecter en tant que `root` sans mot de passe :
     ```php
     $host = 'localhost';
     $dbname = 'gestion_du_materiel';
     $username = 'root';
     $password = '';
     ```
   - Si les paramètres de votre serveur de base de données diffèrent, n'oubliez pas de les modifier dans ce fichier.

5. **Exécution** :
   - Ouvrez votre navigateur internet et naviguez vers l'URL : `http://localhost/Application/`
   - Vous pouvez vous connecter en utilisant les identifiants présents dans la table `inscription` (par exemple : `alves@gmail.com` si tel est le compte d'administration de test).

## 📁 Structure Principale de l'Application

- `/DATA BASE/` : Fichiers SQL, structure et données d'amorçage.
- `/Materiel/`, `/Personne/`, `/Service/`, `/Fonction/`, `/Gerant/` : Pages et scripts liés aux différents modules fonctionnels.
- `/DataTables/` : Plug-in jQuery intégré pour des tableaux de données interactifs et la recherche/pagination.
- `/images/` / `/css/` / `/assets/` / `Script_2.js` : Ressources de style globales, visuels utilisateurs et scripts VanillaJS.
- `dbconnexion.php` : Cœur de la connexion PDO de l'application à MySQL.
- `Admin.php` : Tableau de bord côté administrateur (Interface Principale).
- `Connexion.php` / `Inscription.php` / `Deconnexion.php` : Gestion de l'accès au système.
