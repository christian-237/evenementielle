-- =============================================
-- Plateforme Événementielle - Base de données
-- =============================================
--
-- IMPORT SUR LWS :
--   1. Créez la base et l'utilisateur dans le panneau MySQL de LWS.
--   2. Ouvrez phpMyAdmin, sélectionnez cette base.
--   3. Importez ce fichier (les lignes CREATE DATABASE / USE sont commentées).
--
-- EN LOCAL :
--   Décommentez les lignes CREATE DATABASE et USE ci-dessous.
--
-- ⚠️ COMPTE ADMIN PAR DÉFAUT : admin@admin.com / admin123
--    Changez ce mot de passe dès la première connexion !
--
-- CREATE DATABASE IF NOT EXISTS evenementielle CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE evenementielle;
-- =============================================

-- Désactiver les clés étrangères pour le re-chargement
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS audit_logs, notification_templates, notifications, histoire, table_assignments, tables_plan, venues, activities, rsvp_fields, rsvps, event_admins, guestbook, media, guests, events, users;
SET FOREIGN_KEY_CHECKS=1;

-- =============================================
-- Table: users
-- =============================================
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    telephone VARCHAR(20),
    mot_de_passe VARCHAR(255) NOT NULL,
    avatar VARCHAR(255) DEFAULT NULL,
    role ENUM('super_admin', 'admin', 'organisateur', 'assistant') DEFAULT 'organisateur',
    statut ENUM('actif', 'inactif', 'suspendu') DEFAULT 'actif',
    reset_token VARCHAR(64) DEFAULT NULL,
    reset_expires DATETIME DEFAULT NULL,
    derniere_connexion DATETIME DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Table: events
-- =============================================
CREATE TABLE IF NOT EXISTS events (
    id INT PRIMARY KEY AUTO_INCREMENT,
    proprietaire_id INT NOT NULL,
    nom VARCHAR(150) NOT NULL,
    type ENUM('mariage', 'anniversaire', 'fiancailles', 'bapteme', 'reunion', 'autres') DEFAULT 'mariage',
    description TEXT,
    date_debut DATETIME NOT NULL,
    date_fin DATETIME DEFAULT NULL,
    lieu VARCHAR(255) NOT NULL,
    statut ENUM('brouillon', 'publie', 'archive') DEFAULT 'brouillon',
    url_personnalisee VARCHAR(100) UNIQUE,
    theme VARCHAR(50) DEFAULT 'elegant',
    couleur_primaire VARCHAR(7) DEFAULT '#D4A574',
    couleur_secondaire VARCHAR(7) DEFAULT '#8B6F47',
    police_titre VARCHAR(50) DEFAULT 'Playfair Display',
    police_texte VARCHAR(50) DEFAULT 'Inter',
    contact_urgence VARCHAR(50) DEFAULT NULL,
    code_vestimentaire VARCHAR(100) DEFAULT NULL,
    photo_couverture VARCHAR(255) DEFAULT NULL,
    date_limite_rsvp DATE DEFAULT NULL,
    nombre_visites INT DEFAULT 0,

    -- Visibilité des sections de la page publique
    is_programme_visible TINYINT(1) DEFAULT 1,
    is_infos_visible TINYINT(1) DEFAULT 1,
    is_galerie_visible TINYINT(1) DEFAULT 1,
    is_rsvp_visible TINYINT(1) DEFAULT 1,
    
    -- Colonnes JSON pour fusionner les anciennes tables
    venues_json JSON DEFAULT NULL,       -- Ancienne table: venues
    activities_json JSON DEFAULT NULL,   -- Ancienne table: activities
    histoire_json JSON DEFAULT NULL,     -- Ancienne table: histoire
    settings_json JSON DEFAULT NULL,     -- Pour configuration couleurs, polices, visibilité etc.
    tables_plan_json JSON DEFAULT NULL,  -- Ancienne table: tables_plan
    
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (proprietaire_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_url (url_personnalisee),
    INDEX idx_proprietaire (proprietaire_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Table: guests (A fusionné avec rsvps et table_assignments)
-- =============================================
CREATE TABLE IF NOT EXISTS guests (
    id INT PRIMARY KEY AUTO_INCREMENT,
    event_id INT NOT NULL,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(100) DEFAULT NULL,
    telephone VARCHAR(20) DEFAULT NULL,
    categorie VARCHAR(50) DEFAULT 'ami',
    cote ENUM('marie', 'mariee', 'neutre') DEFAULT 'neutre',
    nombre_places INT DEFAULT 1,
    code_invitation VARCHAR(20) UNIQUE NOT NULL,
    statut_rsvp ENUM('en_attente', 'confirme', 'refuse', 'peut_etre') DEFAULT 'en_attente',
    
    -- Colonne JSON pour fusionner RSVP et Assignation de table
    rsvp_data_json JSON DEFAULT NULL,  -- Hébergement, allergies, menu, enfants, transports, etc.
    table_assignment JSON DEFAULT NULL, -- Info de placement à table
    
    is_present TINYINT(1) DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    INDEX idx_code (code_invitation),
    INDEX idx_event (event_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Table: media
-- =============================================
CREATE TABLE IF NOT EXISTS media (
    id INT PRIMARY KEY AUTO_INCREMENT,
    event_id INT NOT NULL,
    fichier VARCHAR(255) NOT NULL,
    type ENUM('photo', 'video') DEFAULT 'photo',
    album_nom VARCHAR(100) DEFAULT 'Défaut',
    statut ENUM('approuve', 'en_attente', 'rejete') DEFAULT 'approuve',
    ordre INT DEFAULT 0,
    legende VARCHAR(255) DEFAULT NULL,
    uploaded_by INT DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_event (event_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Table: guestbook
-- =============================================
CREATE TABLE IF NOT EXISTS guestbook (
    id INT PRIMARY KEY AUTO_INCREMENT,
    event_id INT NOT NULL,
    guest_id INT DEFAULT NULL,
    auteur_nom VARCHAR(100) DEFAULT 'Anonyme',
    message TEXT NOT NULL,
    is_public TINYINT(1) DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    FOREIGN KEY (guest_id) REFERENCES guests(id) ON DELETE SET NULL,
    INDEX idx_event (event_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Insertions initiales
-- =============================================
-- Compte administrateur par défaut : admin@admin.com / admin123
-- ⚠️ À modifier immédiatement après la première connexion.
INSERT INTO users (nom, prenom, email, telephone, mot_de_passe, role, statut) VALUES
('Admin', 'Super', 'admin@admin.com', '+33600000000', '$2y$10$ZNOxVi5T4kLvwCJvxSC.sexcVT05dVzxSCUJCz1PhXs9OL8JvuXdC', 'super_admin', 'actif');
