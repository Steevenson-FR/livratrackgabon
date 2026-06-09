CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(80) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('responsable', 'livreur', 'client') NOT NULL,
  active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS clients (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL UNIQUE,
  nom VARCHAR(120) NOT NULL,
  telephone VARCHAR(30) NOT NULL,
  adresse VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_clients_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS livreurs (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL UNIQUE,
  nom VARCHAR(120) NOT NULL,
  telephone VARCHAR(30) NOT NULL,
  zone VARCHAR(120) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_livreurs_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS livraisons (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  numero_suivi VARCHAR(30) NOT NULL UNIQUE,
  client_id INT UNSIGNED NOT NULL,
  livreur_id INT UNSIGNED NOT NULL,
  date_envoi DATE NOT NULL,
  date_livraison DATE DEFAULT NULL,
  statut ENUM('enregistree', 'prise_en_charge', 'en_transit', 'arrivee_zone', 'livree', 'annulee') NOT NULL DEFAULT 'enregistree',
  colis_desc TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_livraisons_client FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE RESTRICT,
  CONSTRAINT fk_livraisons_livreur FOREIGN KEY (livreur_id) REFERENCES livreurs(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS etapes (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  livraison_id INT UNSIGNED NOT NULL,
  statut ENUM('enregistree', 'prise_en_charge', 'en_transit', 'arrivee_zone', 'livree', 'annulee') NOT NULL,
  date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  localisation VARCHAR(180) NOT NULL,
  commentaire TEXT DEFAULT NULL,
  auteur_user_id INT UNSIGNED DEFAULT NULL,
  CONSTRAINT fk_etapes_livraison FOREIGN KEY (livraison_id) REFERENCES livraisons(id) ON DELETE CASCADE,
  CONSTRAINT fk_etapes_auteur FOREIGN KEY (auteur_user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO users (id, username, password, role, active) VALUES
(1, 'responsable', '$2y$10$.i1a2E4Uvr4dXZnH9H8onuPV99gjjkiBfvewRJ3cDXqKWvpmZjH2i', 'responsable', 1),
(2, 'livreur1', '$2y$10$.i1a2E4Uvr4dXZnH9H8onuPV99gjjkiBfvewRJ3cDXqKWvpmZjH2i', 'livreur', 1),
(3, 'livreur2', '$2y$10$.i1a2E4Uvr4dXZnH9H8onuPV99gjjkiBfvewRJ3cDXqKWvpmZjH2i', 'livreur', 1),
(4, 'client1', '$2y$10$.i1a2E4Uvr4dXZnH9H8onuPV99gjjkiBfvewRJ3cDXqKWvpmZjH2i', 'client', 1),
(5, 'client2', '$2y$10$.i1a2E4Uvr4dXZnH9H8onuPV99gjjkiBfvewRJ3cDXqKWvpmZjH2i', 'client', 1)
ON DUPLICATE KEY UPDATE username = VALUES(username);

INSERT INTO livreurs (id, user_id, nom, telephone, zone) VALUES
(1, 2, 'Kevin Mba', '+241 66 11 22 33', 'Libreville Centre'),
(2, 3, 'Arielle Ondo', '+241 74 44 55 66', 'Akanda - Owendo')
ON DUPLICATE KEY UPDATE nom = VALUES(nom), telephone = VALUES(telephone), zone = VALUES(zone);

INSERT INTO clients (id, user_id, nom, telephone, adresse) VALUES
(1, 4, 'Nadia Essono', '+241 77 12 34 56', 'Quartier Glass, Libreville'),
(2, 5, 'Patrick Obame', '+241 65 98 76 54', 'Bas de Gue-Gue, Libreville')
ON DUPLICATE KEY UPDATE nom = VALUES(nom), telephone = VALUES(telephone), adresse = VALUES(adresse);

INSERT INTO livraisons (id, numero_suivi, client_id, livreur_id, date_envoi, date_livraison, statut, colis_desc) VALUES
(1, 'LTG-2026-0001', 1, 1, '2026-06-01', '2026-06-03', 'en_transit', 'Carton de fournitures informatiques'),
(2, 'LTG-2026-0002', 2, 2, '2026-06-02', '2026-06-04', 'prise_en_charge', 'Documents administratifs confidentiels')
ON DUPLICATE KEY UPDATE statut = VALUES(statut);

INSERT INTO etapes (livraison_id, statut, date, localisation, commentaire, auteur_user_id) VALUES
(1, 'enregistree', '2026-06-01 09:00:00', 'Agence centrale', 'Colis enregistre.', 1),
(1, 'prise_en_charge', '2026-06-01 11:30:00', 'Agence centrale', 'Colis confie au livreur.', 2),
(1, 'en_transit', '2026-06-02 08:15:00', 'Libreville Centre', 'Livraison en route.', 2),
(2, 'enregistree', '2026-06-02 10:00:00', 'Agence centrale', 'Livraison creee.', 1),
(2, 'prise_en_charge', '2026-06-02 12:00:00', 'Owendo', 'Colis pris en charge.', 3);

-- Ajout email + reset password
ALTER TABLE users ADD COLUMN IF NOT EXISTS email VARCHAR(180) DEFAULT NULL;
ALTER TABLE clients ADD COLUMN IF NOT EXISTS email VARCHAR(180) DEFAULT NULL;

CREATE TABLE IF NOT EXISTS password_resets (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(180) NOT NULL,
  token VARCHAR(100) NOT NULL UNIQUE,
  expires_at DATETIME NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Emails de demo
UPDATE users SET email = 'responsable@livratrack.ga' WHERE id = 1;
UPDATE users SET email = 'livreur1@livratrack.ga'    WHERE id = 2;
UPDATE users SET email = 'livreur2@livratrack.ga'    WHERE id = 3;
UPDATE users SET email = 'nadia.essono@email.ga'     WHERE id = 4;
UPDATE users SET email = 'patrick.obame@email.ga'    WHERE id = 5;