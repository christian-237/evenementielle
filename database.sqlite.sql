-- =============================================
-- Plateforme Événementielle - Schéma SQLite
-- =============================================
--
-- Utilisation :
--   php deploy/init-sqlite.php
--   (ou --output=/chemin/vers/database.sqlite --force)
--
-- Le fichier généré doit rester hors du dossier public
-- (par défaut : storage/database.sqlite).
--
-- ⚠️ COMPTE ADMIN PAR DÉFAUT : admin@admin.com / admin123
--    Changez ce mot de passe dès la première connexion !
-- =============================================

PRAGMA foreign_keys = OFF;

-- Tables historiques (certaines ne sont plus utilisées)
DROP TABLE IF EXISTS audit_logs;
DROP TABLE IF EXISTS notification_templates;
DROP TABLE IF EXISTS notifications;
DROP TABLE IF EXISTS histoire;
DROP TABLE IF EXISTS table_assignments;
DROP TABLE IF EXISTS tables_plan;
DROP TABLE IF EXISTS venues;
DROP TABLE IF EXISTS activities;
DROP TABLE IF EXISTS rsvp_fields;
DROP TABLE IF EXISTS rsvps;
DROP TABLE IF EXISTS event_admins;
DROP TABLE IF EXISTS guestbook;
DROP TABLE IF EXISTS media;
DROP TABLE IF EXISTS guests;
DROP TABLE IF EXISTS events;
DROP TABLE IF EXISTS users;

-- =============================================
-- Table: users
-- =============================================
CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prenom TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    telephone TEXT DEFAULT NULL,
    mot_de_passe TEXT NOT NULL,
    avatar TEXT DEFAULT NULL,
    role TEXT NOT NULL DEFAULT 'organisateur'
        CHECK (role IN ('super_admin', 'admin', 'organisateur', 'assistant')),
    statut TEXT NOT NULL DEFAULT 'actif'
        CHECK (statut IN ('actif', 'inactif', 'suspendu')),
    reset_token TEXT DEFAULT NULL,
    reset_expires TEXT DEFAULT NULL,
    google_id TEXT DEFAULT NULL,
    derniere_connexion TEXT DEFAULT NULL,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT DEFAULT CURRENT_TIMESTAMP
);

CREATE UNIQUE INDEX idx_users_google_id ON users(google_id);

-- =============================================
-- Table: events
-- =============================================
CREATE TABLE events (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    proprietaire_id INTEGER NOT NULL,
    nom TEXT NOT NULL,
    type TEXT NOT NULL DEFAULT 'mariage'
        CHECK (type IN ('mariage', 'anniversaire', 'fiancailles', 'bapteme', 'reunion', 'autres')),
    description TEXT DEFAULT NULL,
    date_debut TEXT NOT NULL,
    date_fin TEXT DEFAULT NULL,
    lieu TEXT NOT NULL,
    statut TEXT NOT NULL DEFAULT 'brouillon'
        CHECK (statut IN ('brouillon', 'publie', 'archive')),
    url_personnalisee TEXT UNIQUE,
    theme TEXT DEFAULT 'elegant',
    couleur_primaire TEXT DEFAULT '#D4A574',
    couleur_secondaire TEXT DEFAULT '#8B6F47',
    police_titre TEXT DEFAULT 'Playfair Display',
    police_texte TEXT DEFAULT 'Inter',
    contact_urgence TEXT DEFAULT NULL,
    code_vestimentaire TEXT DEFAULT NULL,
    photo_couverture TEXT DEFAULT NULL,
    date_limite_rsvp TEXT DEFAULT NULL,
    nombre_visites INTEGER NOT NULL DEFAULT 0,

    -- Visibilité des sections de la page publique
    is_programme_visible INTEGER NOT NULL DEFAULT 1,
    is_infos_visible INTEGER NOT NULL DEFAULT 1,
    is_galerie_visible INTEGER NOT NULL DEFAULT 1,
    is_rsvp_visible INTEGER NOT NULL DEFAULT 1,

    -- Colonnes JSON (stockées en texte)
    venues_json TEXT DEFAULT NULL,
    activities_json TEXT DEFAULT NULL,
    histoire_json TEXT DEFAULT NULL,
    settings_json TEXT DEFAULT NULL,
    tables_plan_json TEXT DEFAULT NULL,

    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (proprietaire_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE INDEX idx_events_url ON events(url_personnalisee);
CREATE INDEX idx_events_proprietaire ON events(proprietaire_id);

-- =============================================
-- Table: guests
-- =============================================
CREATE TABLE guests (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    event_id INTEGER NOT NULL,
    nom TEXT NOT NULL,
    prenom TEXT NOT NULL,
    email TEXT DEFAULT NULL,
    telephone TEXT DEFAULT NULL,
    categorie TEXT DEFAULT 'ami',
    cote TEXT NOT NULL DEFAULT 'neutre'
        CHECK (cote IN ('marie', 'mariee', 'neutre')),
    nombre_places INTEGER NOT NULL DEFAULT 1,
    code_invitation TEXT NOT NULL UNIQUE,
    statut_rsvp TEXT NOT NULL DEFAULT 'en_attente'
        CHECK (statut_rsvp IN ('en_attente', 'confirme', 'refuse', 'peut_etre')),

    rsvp_data_json TEXT DEFAULT NULL,
    table_assignment TEXT DEFAULT NULL,

    is_present INTEGER NOT NULL DEFAULT 0,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
);

CREATE INDEX idx_guests_event ON guests(event_id);

-- =============================================
-- Table: media
-- =============================================
CREATE TABLE media (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    event_id INTEGER NOT NULL,
    fichier TEXT NOT NULL,
    type TEXT NOT NULL DEFAULT 'photo'
        CHECK (type IN ('photo', 'video')),
    album_nom TEXT DEFAULT 'Défaut',
    statut TEXT NOT NULL DEFAULT 'approuve'
        CHECK (statut IN ('approuve', 'en_attente', 'rejete')),
    ordre INTEGER NOT NULL DEFAULT 0,
    legende TEXT DEFAULT NULL,
    uploaded_by INTEGER DEFAULT NULL,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE INDEX idx_media_event ON media(event_id);

-- =============================================
-- Table: guestbook
-- =============================================
CREATE TABLE guestbook (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    event_id INTEGER NOT NULL,
    guest_id INTEGER DEFAULT NULL,
    auteur_nom TEXT DEFAULT 'Anonyme',
    message TEXT NOT NULL,
    is_public INTEGER NOT NULL DEFAULT 1,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    FOREIGN KEY (guest_id) REFERENCES guests(id) ON DELETE SET NULL
);

CREATE INDEX idx_guestbook_event ON guestbook(event_id);

-- =============================================
-- Insertions initiales
-- =============================================
-- Compte administrateur par défaut : admin@admin.com / admin123
-- ⚠️ À modifier immédiatement après la première connexion.
INSERT INTO users (nom, prenom, email, telephone, mot_de_passe, role, statut) VALUES
('Admin', 'Super', 'admin@admin.com', '+33600000000', '$2y$10$ZNOxVi5T4kLvwCJvxSC.sexcVT05dVzxSCUJCz1PhXs9OL8JvuXdC', 'super_admin', 'actif');

PRAGMA foreign_keys = ON;
