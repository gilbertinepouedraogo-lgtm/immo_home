# 🏠 IMMO HOME — Système de Gestion Immobilière
**Université Aube Nouvelle | ISIG HIGH TEC | L2 IT 2025-2026**

---

## 📋 Description
Plateforme web de gestion immobilière pour le Burkina Faso.
Architecture MVC en PHP pur + MySQL. Thème Noir & Doré.

---

## ⚙️ Prérequis
- PHP ≥ 7.4 (recommandé 8.1+)
- MySQL ≥ 5.7 ou MariaDB ≥ 10.3
- Apache avec `mod_rewrite` activé
- XAMPP / WAMP / Laragon (recommandé)

---

## 🚀 Installation

### Étape 1 — Cloner / Copier le projet
```
Copier le dossier `immo_home/` dans votre répertoire web :
- XAMPP  → C:/xampp/htdocs/immo_home/
- WAMP   → C:/wamp64/www/immo_home/
- Linux  → /var/www/html/immo_home/
```

### Étape 2 — Créer la base de données
1. Ouvrir **phpMyAdmin** (http://localhost/phpmyadmin)
2. Créer une base nommée `immo_home`
3. Importer le fichier `database.sql`

### Étape 3 — Configurer la connexion
Éditer `config/database.php` :
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'immo_home');
define('DB_USER', 'root');        // votre utilisateur MySQL
define('DB_PASS', '');            // votre mot de passe MySQL
define('BASE_URL',   'http://localhost/immo_home/public/index.php/');
define('STATIC_URL', 'http://localhost/immo_home/public/');
```

### Étape 4 — Créer le dossier uploads
```
immo_home/public/images/uploads/   (doit être accessible en écriture)
```
Sur Linux : `chmod 755 public/images/uploads/`

### Étape 5 — Activer mod_rewrite (Apache)
Dans `httpd.conf` ou `apache2.conf`, vérifier :
```apache
AllowOverride All
```

### Étape 6 — Accéder au site
```
http://localhost/immo_home/public/
```
ou avec redirection racine :
```
http://localhost/immo_home/
```

---

## 👤 Comptes de démonstration
| Rôle    | Email                  | Mot de passe |
|---------|------------------------|--------------|
| Manager | oht@reb.com   | 12345678   |
| Agent   | agent@1.com      | 12345678   |
| Client  | client@1.com     | 12345678   |
| Bailleur| bailleur@1.com   | 12345678   |

---

## 🏗️ Architecture MVC
```
immo_home/
├── config/          → Configuration BDD
├── core/            → Classes de base (Database, Router, Auth, Model)
├── controllers/     → Contrôleurs (Auth, Home, Client, Bailleur, Agent, Manager)
├── models/          → Modèles (Utilisateur, Propriete, Visite, Favori)
├── views/           → Vues PHP (auth, client, bailleur, agent, manager, shared)
├── public/          → Point d'entrée web (index.php, css, js, images)
│   ├── index.php    → Front Controller
│   ├── .htaccess    → Réécriture URLs
│   ├── css/style.css
│   ├── js/app.js
│   └── images/uploads/
├── tests/           → Tests unitaires (php tests/UnitTests.php)
└── database.sql     → Script SQL complet
```

---

## 🔐 Sécurité implémentée
- ✅ Mots de passe hashés **bcrypt** (cost 12)
- ✅ **Requêtes préparées PDO** (protection injections SQL)
- ✅ **Tokens CSRF** sur tous les formulaires POST
- ✅ Échappement **htmlspecialchars** sur toutes les sorties
- ✅ Contrôle d'accès par **rôle** (Auth::requireRole)
- ✅ Session sécurisée avec **session_regenerate_id**
- ✅ Validation côté serveur de toutes les entrées
- ✅ Headers de sécurité Apache (.htaccess)

---

## 🧪 Tests unitaires
```bash
php tests/UnitTests.php
```
**7 groupes de tests** couvrant :
1. Hashage & vérification mots de passe
2. Validation email
3. Logique statut annonces
4. Logique statut visites
5. Validation propriété
6. Formatage prix
7. Contrôle d'accès par rôle

---

## 📦 Livrables
- `database.sql` — Script SQL création + données démo
- `immo_home/` — Code source complet
- `tests/UnitTests.php` — Tests unitaires
- `.htaccess` — Configuration Apache

---

## 👥 Fonctionnalités par rôle

### 🌐 Visiteur anonyme
- Consulter toutes les propriétés publiées
- Filtrer par type, option, usage, zone
- Voir les fiches détaillées (sans contacts bailleur)

### 👤 Client
- Tableau de bord personnel
- Recherche et filtrage avancés
- Ajout aux favoris / liste favoris
- Demande de visite avec date et message
- Historique visites avec statuts

### 🏘️ Bailleur
- Dépôt d'annonces (photos, description, prix...)
- Suivi statut annonces (en attente / publiée / retirée)
- Modification et suppression de ses annonces

### 👔 Agent
- Validation / refus des annonces bailleurs
- Traitement des demandes de visite
- Consultation liste clients affectés
- Ajout direct de propriétés de l'agence

### ⭐ Manager
- Gestion complète des utilisateurs (CRUD + statuts)
- Affectation clients ↔ agents
- Tableau de bord statistique (biens par type, visites/mois)
- Retrait d'annonces publiques

---

*Proposé par M. LOYA Y. et M. TRAORE G. — ISIG HIGH TEC*
