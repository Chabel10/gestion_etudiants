# 🎓 Gestion Étudiants

Mini application web de gestion des étudiants — HTML, CSS, JavaScript, PHP, MySQL.

## Stack technique
- **Frontend** : HTML5, CSS3 (custom design system), JavaScript vanilla
- **Backend** : PHP 8+ avec PDO
- **Base de données** : MySQL / MariaDB

---

## 🚀 Installation rapide

### 1. Cloner le projet
```bash
    git clone https://github.com/chabel10/gestion_etudiants.git
cd gestion_etudiants
```

### 2. Base de données
```bash
mysql -u root -p < database.sql
```
> Ça crée la DB, les tables, et quelques données de test.

### 3. Configuration
Ouvre `config/db.php` et modifie :
```php
define('DB_USER', 'root');   // ton user MySQL
define('DB_PASS', '');       // ton mot de passe
```

### 4. Lancer
Place le projet dans `htdocs/` (XAMPP) ou `www/` (Laragon/WAMP),
puis ouvre : `http://localhost/gestion_etudiants/`

---

## 📁 Structure du projet

```
gestion_etudiants/
│
├── index.php          # Page principale (liste + formulaire ajout)
├── traitement.php     # Insertion en base
├── update.php         # Formulaire + traitement modification
├── delete.php         # Suppression
├── database.sql       # Script SQL (DB + tables + données test)
│
├── config/
│   └── db.php         # Connexion PDO réutilisable
│
└── assets/
    ├── css/style.css  # Feuille de style commune
    └── js/script.js   # Validation JS + confirmation suppression
```

---

## 🌿 Workflow Git

```bash
# Initialisation (déjà fait si cloné)
git init
git add .
git commit -m "init: structure du projet"

# Lier GitHub
git remote add origin https://github.com/Chabel10/gestion_etudiants.git
git push -u origin main

# Créer la branche de développement
git checkout -b develop

# Travailler sur develop, commit régulièrement...
git add .
git commit -m "feat: ajout formulaire étudiant"
git push origin develop

# Fusion finale
git checkout main
git merge develop
git push origin main
```

---

## ✅ Fonctionnalités

- [x] Ajouter un étudiant (nom, prénom, filière)
- [x] Afficher la liste avec jointure filière
- [x] Modifier un étudiant (formulaire pré-rempli)
- [x] Supprimer un étudiant (confirmation JS)
- [x] Validation JavaScript côté client
- [x] Requêtes SQL préparées (sécurité)
- [x] Flash messages après actions
- [x] Design responsive cohérent sur toutes les pages
