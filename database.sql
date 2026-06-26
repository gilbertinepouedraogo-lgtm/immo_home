-- ============================================================
-- IMMO HOME - Script SQL de création de la base de données
-- Université Aube Nouvelle - ISIG HIGH TEC - L2 IT 2025-2026
-- ============================================================

CREATE DATABASE IF NOT EXISTS immo_home CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE immo_home;

-- Table des utilisateurs (tous rôles confondus)
CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    telephone VARCHAR(20),
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('visiteur','client','bailleur','agent','manager') NOT NULL DEFAULT 'client',
    statut ENUM('actif','inactif','suspendu') NOT NULL DEFAULT 'actif',
    avatar VARCHAR(255) DEFAULT NULL,
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    date_modification DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Table des propriétés / annonces
CREATE TABLE proprietes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bailleur_id INT NOT NULL,
    agent_id INT DEFAULT NULL,
    titre VARCHAR(200) NOT NULL,
    description TEXT,
    type ENUM('terrain','batiment','appartement','villa','commerce','bureau') NOT NULL,
    usage_bien SET('residence','bureau','commerce','agriculture') NOT NULL,
    option_bien ENUM('location','vente') NOT NULL,
    zone_geographique VARCHAR(200) NOT NULL,
    superficie DECIMAL(10,2),
    prix DECIMAL(15,2) NOT NULL,
    statut ENUM('en_attente','publiee','retiree','refusee') NOT NULL DEFAULT 'en_attente',
    motif_refus TEXT DEFAULT NULL,
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    date_modification DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (bailleur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (agent_id) REFERENCES utilisateurs(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Table des photos de propriétés
CREATE TABLE photos_proprietes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    propriete_id INT NOT NULL,
    chemin_fichier VARCHAR(500) NOT NULL,
    est_principale TINYINT(1) DEFAULT 0,
    date_ajout DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (propriete_id) REFERENCES proprietes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Table des favoris
CREATE TABLE favoris (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    propriete_id INT NOT NULL,
    date_ajout DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_favori (client_id, propriete_id),
    FOREIGN KEY (client_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (propriete_id) REFERENCES proprietes(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Table des demandes de visite
CREATE TABLE demandes_visite (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    propriete_id INT NOT NULL,
    agent_id INT DEFAULT NULL,
    date_souhaitee DATE NOT NULL,
    heure_souhaitee TIME DEFAULT NULL,
    message TEXT,
    statut ENUM('en_attente','validee','refusee') NOT NULL DEFAULT 'en_attente',
    motif_refus TEXT DEFAULT NULL,
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    date_modification DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (propriete_id) REFERENCES proprietes(id) ON DELETE CASCADE,
    FOREIGN KEY (agent_id) REFERENCES utilisateurs(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Table d'affectation clients-agents
CREATE TABLE affectations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    agent_id INT NOT NULL,
    manager_id INT NOT NULL,
    date_affectation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    est_active TINYINT(1) DEFAULT 1,
    UNIQUE KEY unique_affectation_active (client_id, est_active),
    FOREIGN KEY (client_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (agent_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (manager_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Table des messages/notifications
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    destinataire_id INT NOT NULL,
    expediteur_id INT DEFAULT NULL,
    type ENUM('visite','annonce','affectation','systeme') NOT NULL,
    titre VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    est_lue TINYINT(1) DEFAULT 0,
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (destinataire_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- DONNÉES DE DÉMARRAGE
-- ============================================================

-- Manager par défaut (mot de passe: Manager2025!)
INSERT INTO utilisateurs (nom, prenom, email, telephone, mot_de_passe, role, statut) VALUES
('Admin', 'ImmoHome', 'manager@immohome.bf', '+226 00000000',
 '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uXSSku68K', -- password: password
 'manager', 'actif');

-- Agent exemple (mot de passe: Agent2025!)
INSERT INTO utilisateurs (nom, prenom, email, telephone, mot_de_passe, role, statut) VALUES
('Ouedraogo', 'Issouf', 'agent@immohome.bf', '+226 70000001',
 '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uXSSku68K',
 'agent', 'actif');

-- Client exemple
INSERT INTO utilisateurs (nom, prenom, email, telephone, mot_de_passe, role, statut) VALUES
('Sawadogo', 'Fatima', 'client@immohome.bf', '+226 76000002',
 '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uXSSku68K',
 'client', 'actif');

-- Bailleur exemple
INSERT INTO utilisateurs (nom, prenom, email, telephone, mot_de_passe, role, statut) VALUES
('Zongo', 'Paul', 'bailleur@immohome.bf', '+226 65000003',
 '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uXSSku68K',
 'bailleur', 'actif');

-- Propriétés exemples
INSERT INTO proprietes (bailleur_id, agent_id, titre, description, type, usage_bien, option_bien, zone_geographique, superficie, prix, statut) VALUES
(4, 2, 'Villa moderne à Ouaga 2000', 'Magnifique villa de standing avec piscine, 4 chambres, 3 salles de bain, garage 2 voitures. Quartier résidentiel sécurisé.', 'villa', 'residence', 'location', 'Ouaga 2000, Ouagadougou', 350.00, 500000.00, 'publiee'),
(4, 2, 'Appartement F3 Secteur 15', 'Appartement moderne au 2ème étage, 3 pièces, cuisine équipée, balcon. Proche des commodités.', 'appartement', 'residence', 'location', 'Secteur 15, Ouagadougou', 85.00, 150000.00, 'publiee'),
(4, 2, 'Terrain constructible Pissy', 'Grand terrain viabilisé de 600m², titre foncier disponible, idéal construction villa ou immeuble.', 'terrain', 'residence,commerce', 'vente', 'Pissy, Ouagadougou', 600.00, 8000000.00, 'publiee'),
(4, 2, 'Local commercial Zone du Bois', 'Local commercial en rez-de-chaussée, 2 pièces, accessible, parking disponible.', 'commerce', 'commerce', 'location', 'Zone du Bois, Ouagadougou', 120.00, 200000.00, 'publiee'),
(4, 2, 'Bureau climatisé Wemtenga', 'Open space moderne de 80m², climatisation centrale, salle de réunion, parking sécurisé.', 'bureau', 'bureau', 'location', 'Wemtenga, Ouagadougou', 80.00, 300000.00, 'publiee'),
(4, NULL, 'Villa en attente de validation', 'Villa à valider par un agent.', 'villa', 'residence', 'vente', 'Karpala, Ouagadougou', 200.00, 25000000.00, 'en_attente');

-- Photos des propriétés (chemins placeholder)
INSERT INTO photos_proprietes (propriete_id, chemin_fichier, est_principale) VALUES
(1, 'images/uploads/default_villa.jpg', 1),
(2, 'images/uploads/default_appart.jpg', 1),
(3, 'images/uploads/default_terrain.jpg', 1),
(4, 'images/uploads/default_commerce.jpg', 1),
(5, 'images/uploads/default_bureau.jpg', 1);

-- Affectation client-agent
INSERT INTO affectations (client_id, agent_id, manager_id) VALUES (3, 2, 1);
