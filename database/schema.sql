CREATE TABLE IF NOT EXISTS utilisateurs (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 prenom VARCHAR(100) NOT NULL, nom VARCHAR(100) NOT NULL,
 age TINYINT UNSIGNED NULL, ville VARCHAR(100), pays VARCHAR(100),
 email VARCHAR(255), role VARCHAR(100), statut VARCHAR(100),
 date_inscription DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 score INT NOT NULL DEFAULT 0,
 INDEX idx_nom_prenom(nom,prenom), INDEX idx_prenom(prenom),
 INDEX idx_ville(ville), INDEX idx_pays(pays), INDEX idx_statut(statut), INDEX idx_role(role), INDEX idx_date(date_inscription)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
