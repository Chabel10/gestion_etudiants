-- ══════════════════════════════════════════
--  SCRIPT SQL — gestion_etudiants
--  À importer dans phpMyAdmin ou via MySQL CLI :
--  mysql -u root -p < database.sql
-- ══════════════════════════════════════════

CREATE DATABASE IF NOT EXISTS gestion_etudiants
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE gestion_etudiants;

-- ─── TABLE : filieres ───────────────────────
CREATE TABLE IF NOT EXISTS filieres (
    id  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─── TABLE : etudiants ──────────────────────
CREATE TABLE IF NOT EXISTS etudiants (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom        VARCHAR(100) NOT NULL,
    prenom     VARCHAR(100) NOT NULL,
    filiere_id INT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_filiere
        FOREIGN KEY (filiere_id)
        REFERENCES filieres(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─── DONNÉES DE TEST ────────────────────────
INSERT INTO filieres (nom) VALUES
    ('Développement Web & Mobile'),
    ('Intelligence Artificielle'),
    ('Réseaux & Sécurité'),
    ('Data Science'),
    ('Cybersécurité'),
    ('Cloud Computing');

-- Quelques étudiants de test (facultatif)
INSERT INTO etudiants (nom, prenom, filiere_id) VALUES
    ('Adjovi',   'Koffi',   1),
    ('Azonsi',   'Marlène', 2),
    ('Dossou',   'Patrick', 3),
    ('Hounkpè',  'Fatima',  1),
    ('Agossou',  'Jean',    4);
