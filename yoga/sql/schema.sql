-- Table des messages du formulaire de contact.
-- À exécuter une fois, par exemple dans phpMyAdmin (onglet « SQL »).
CREATE TABLE IF NOT EXISTS messages (
  id       INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nom      VARCHAR(100) NOT NULL,
  email    VARCHAR(190) NOT NULL,
  message  TEXT         NOT NULL,
  cree_le  DATETIME     NOT NULL,
  lu       TINYINT(1)   NOT NULL DEFAULT 0,
  INDEX idx_cree_le (cree_le)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
