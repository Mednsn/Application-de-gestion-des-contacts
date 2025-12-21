# Gestion des Contacts #

## Contexte du projet
_ConnectSys, une jeune entreprise spécialisée dans les solutions web sécurisées, souhaite créer une application permettant aux utilisateurs de créer un compte et de gérer une liste privée de contacts via une interface web intuitive.

_Ce projet couvre :
- Backend : PHP 8 procédural + MySQLi
- Frontend : HTML5, CSS3, Bootstrap, JavaScript
- Validation des formulaires côté client et côté serveur
- Gestion des sessions et sécurité

## Fonctionnalités

### Authentification
- Inscription avec validation côté client et serveur
- Connexion sécurisée
- Déconnexion
- Gestion des sessions utilisateur

### Profil utilisateur
- Affichage du nom d’utilisateur
- Affichage de la date d’inscription
- Affichage de l’heure de connexion via session

### Gestion des contacts
- Liste des contacts (Nom, Téléphone, Email, Adresse)
- Ajout, modification, suppression
- Formulaire avec pré-remplissage en mode édition
- Validation côté client et serveur
- Message si la liste est vide

### Navigation et sécurité
- Redirection automatique selon l’état de connexion
- Pages sécurisées selon le statut utilisateur



## Structure du projet

GestionContacts/
│
├── README.md
├── config.php          # Connexion à la base de données
├── init.sql            # Script SQL pour créer les tables et insérer données de test
├── assets/             # Dossier pour CSS, JS, images
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── script.js
│   └── img/
│      
│
├── index.php           # Page d’accueil
├── login.php           # Page de connexion
├── register.php        # Page d’inscription
├── profile.php         # Page profil utilisateur
├── contacts.php        # Gestion des contacts (liste + formulaire)
├── update.php          # Script pour modification des contacts
└── logout.php          # Déconnexion
