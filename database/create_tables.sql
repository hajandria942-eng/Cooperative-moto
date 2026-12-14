CREATE TABLE moto (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  immatriculation VARCHAR(32) NOT NULL,
  modele VARCHAR(100),
  PRIMARY KEY (id),
  UNIQUE KEY uq_moto_immatriculation (immatriculation)
);

CREATE TABLE livreur (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nom VARCHAR(100) NOT NULL,
  prenom VARCHAR(100) NOT NULL,
  PRIMARY KEY (id)
);

CREATE TABLE depot (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nom VARCHAR(150) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_depot_nom (nom)
);

CREATE TABLE zone (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nom VARCHAR(150) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_zone_nom (nom)
);

CREATE TABLE distance_trajet (
  depot_id INT UNSIGNED NOT NULL,
  zone_id INT UNSIGNED NOT NULL,
  distance_km DECIMAL(8,2) NOT NULL,
  PRIMARY KEY (depot_id, zone_id),
  CONSTRAINT chk_distance_non_negative CHECK (distance_km >= 0),
  CONSTRAINT fk_distance_depot FOREIGN KEY (depot_id) REFERENCES depot(id),
  CONSTRAINT fk_distance_zone FOREIGN KEY (zone_id) REFERENCES zone(id)
);

CREATE TABLE tournee (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  date_debut DATETIME NOT NULL,
  date_fin DATETIME NOT NULL,
  livreur_id INT UNSIGNED NOT NULL,
  moto_id INT UNSIGNED NOT NULL,
  depot_id INT UNSIGNED NOT NULL,
  zone_id INT UNSIGNED NOT NULL,
  distance_km DECIMAL(8,2) NOT NULL,
  recette DECIMAL(12,2) NOT NULL DEFAULT 0,
  carburant DECIMAL(12,2) NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  KEY idx_tournee_moto_dates (moto_id, date_debut, date_fin),
  KEY idx_tournee_livreur_dates (livreur_id, date_debut, date_fin),
  CONSTRAINT chk_tournee_dates CHECK (date_fin > date_debut),
  CONSTRAINT chk_tournee_distance CHECK (distance_km >= 0),
  CONSTRAINT chk_tournee_recette CHECK (recette >= 0),
  CONSTRAINT chk_tournee_carburant CHECK (carburant >= 0),
  CONSTRAINT fk_tournee_livreur FOREIGN KEY (livreur_id) REFERENCES livreur(id),
  CONSTRAINT fk_tournee_moto FOREIGN KEY (moto_id) REFERENCES moto(id),
  CONSTRAINT fk_tournee_depot FOREIGN KEY (depot_id) REFERENCES depot(id),
  CONSTRAINT fk_tournee_zone FOREIGN KEY (zone_id) REFERENCES zone(id)
);

CREATE TABLE panne (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  moto_id INT UNSIGNED NOT NULL,
  date_debut DATETIME NOT NULL,
  date_fin DATETIME NOT NULL,
  motif TEXT,
  PRIMARY KEY (id),
  KEY idx_panne_moto_dates (moto_id, date_debut, date_fin),
  CONSTRAINT chk_panne_dates CHECK (date_fin >= date_debut),
  CONSTRAINT fk_panne_moto FOREIGN KEY (moto_id) REFERENCES moto(id)
);

CREATE TABLE versement_minimum (
  moto_id INT UNSIGNED NOT NULL,
  montant_min DECIMAL(12,2) NOT NULL,
  PRIMARY KEY (moto_id),
  CONSTRAINT chk_versement_minimum CHECK (montant_min >= 0),
  CONSTRAINT fk_versement_moto FOREIGN KEY (moto_id) REFERENCES moto(id)
);

CREATE TABLE parametre_salaire (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  date_effective DATE NOT NULL,
  taux_inferieur DECIMAL(5,4) NOT NULL,
  taux_superieur DECIMAL(5,4) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_parametre_date (date_effective),
  CONSTRAINT chk_taux_inferieur CHECK (taux_inferieur BETWEEN 0 AND 1),
  CONSTRAINT chk_taux_superieur CHECK (taux_superieur BETWEEN 0 AND 1)
);

CREATE TABLE salaire_journalier (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  livreur_id INT UNSIGNED NOT NULL,
  moto_id INT UNSIGNED NOT NULL,
  date_jour DATE NOT NULL,
  versement DECIMAL(12,2) NOT NULL,
  minimum_applique DECIMAL(12,2) NOT NULL,
  taux_applique DECIMAL(5,4) NOT NULL,
  salaire DECIMAL(12,2) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_salaire_livreur_moto_jour (livreur_id, moto_id, date_jour),
  CONSTRAINT fk_salaire_livreur FOREIGN KEY (livreur_id) REFERENCES livreur(id),
  CONSTRAINT fk_salaire_moto FOREIGN KEY (moto_id) REFERENCES moto(id)
);

