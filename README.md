# ELITE BUSINESS — Plateforme E-Commerce Haut de Gamme

> Boutique de référence spécialisée dans la vente de matériel informatique, ordinateurs portables, PC gaming, écrans et accessoires technologiques à Dakar, Sénégal.

---

## 🚀 Technologies Utilisées

* **Backend** : PHP 8+ (Architecture MVC Orientée Objet, PDO, Sessions DB-backed, CSRF, Rate Limiting).
* **Base de données** : MySQL 8+ (Schéma relationnel normalisé, clés étrangères, index, transactions).
* **Frontend** : HTML5 sémantique, Tailwind CSS v3.4 (compilé via CLI minifié), Vanilla JavaScript ES6+ (AJAX / Fetch API).
* **Devise Principale** : Francs CFA (XOF / FCFA).
* **Sécurité** : Protection contre SQL Injection (Requêtes préparées PDO), XSS, CSRF, Attaques par Brute-Force, Sessions sécurisées.

---

## 📁 Architecture du Projet

```
elite_business/
├── app/
│   ├── Controllers/        # Contrôleurs Web & Admin (Shop, Cart, Checkout, Auth...)
│   ├── Core/               # Noyau (Router, Request, Response, Database, Csrf...)
│   ├── Helpers/            # Fonctions utilitaires (format_price, e, url...)
│   ├── Middleware/         # Authentification client & RBAC admin
│   ├── Models/             # Modèles de données Active-Record
│   └── Views/              # Vues Blade-like (Layouts, Partials, Pages)
├── config/                 # Fichiers de configuration (app, database, mail...)
├── database/
│   ├── migrations/         # Schéma complet de la base (schema.sql)
│   └── seeders/            # Données réelles de démarrage (DatabaseSeeder.php)
├── public/
│   ├── assets/             # CSS compilé, JS moteur, Images logos et produits
│   ├── index.php           # Front Controller unique
│   └── .htaccess           # Réécriture d'URL Apache
├── resources/css/          # Source Tailwind CSS
├── routes/                 # Déclaration des routes (web.php, admin.php)
└── tests/                  # Suite de tests fonctionnels automatisés
```

---

## 🛠️ Installation & Démarrage Local

### 1. Configuration de l'environnement (.env)
Copiez le fichier d'exemple et renseignez vos accès :
```bash
cp .env.example .env
```
Assurez-vous que vos identifiants MySQL (Laragon/WAMP) correspondent dans `.env` (sur Laragon, le mot de passe root est vide par défaut) :
```ini
DB_HOST=127.0.0.1
DB_DATABASE=elite_business
DB_USERNAME=root
DB_PASSWORD=
```

### 2. Initialisation de la Base de Données
Le schéma SQL et le seeder peuvent être exécutés directement :
```bash
# Exécution du seeder (crée les tables, produits réels, admins et devises)
php database/seeders/DatabaseSeeder.php
```

### 3. Compilation des Feuilles de Style (Tailwind CSS)
```bash
npm install
npm run build
```

### 4. Lancer le Serveur de Développement
```bash
php -S localhost:8000 -t public
```

---

## 🔑 Identifiants d'Accès de Test

### Espace Administration (Back-Office)
* **URL** : `http://localhost:8000/admin/connexion`
* **Email** : `admin@elitebusiness.sn`
* **Mot de passe** : `Admin@2026`

### Compte Client Démo
* **URL** : `http://localhost:8000/connexion`
* **Email** : `client@elitebusiness.sn`
* **Mot de passe** : `Client@2026`

---

## 💳 Méthodes de Paiement Locales
* **Wave Mobile Money** (Instantané)
* **Orange Money** (Instantané)
* **Paiement en espèces à la livraison** (Dakar & Banlieue)
* **Cartes Bancaires** (Visa / Mastercard)
