CREATE DATABASE coop_moto;
use coop_moto;

CREATE TABLE motos (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  immatriculation VARCHAR(32) NOT NULL,
  modele VARCHAR(100),
  PRIMARY KEY (id),
  UNIQUE KEY uq_motos_immatriculation (immatriculation)
);

CREATE TABLE livreurs (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nom VARCHAR(100) NOT NULL,
  prenom VARCHAR(100) NOT NULL,
  PRIMARY KEY (id)
);

CREATE TABLE depots (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nom VARCHAR(150) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_depots_nom (nom)
);

CREATE TABLE zones_livraison (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nom VARCHAR(150) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_zones_livraison_nom (nom)
);

CREATE TABLE distances_trajets (
  depot_id INT UNSIGNED NOT NULL,
  zone_id INT UNSIGNED NOT NULL,
  distance_km DECIMAL(8,2) NOT NULL,
  PRIMARY KEY (depot_id, zone_id),
  CONSTRAINT chk_distance_non_negative CHECK (distance_km >= 0),
  CONSTRAINT fk_distances_trajets_depots FOREIGN KEY (depot_id) REFERENCES depots(id),
  CONSTRAINT fk_distances_trajets_zones_livraison FOREIGN KEY (zone_id) REFERENCES zones_livraison(id)
);

CREATE TABLE tournees (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  date_debut DATETIME NOT NULL,
  date_fin DATETIME NOT NULL,
  recette DECIMAL(12,2) NOT NULL DEFAULT 0,
  carburant DECIMAL(12,2) NOT NULL DEFAULT 0,
  moto_id INT UNSIGNED NOT NULL,
  livreur_id INT UNSIGNED NOT NULL,
  depot_id INT UNSIGNED NOT NULL,
  zone_id INT UNSIGNED NOT NULL,
  distance_km DECIMAL(8,2) NOT NULL,
  PRIMARY KEY (id),
  KEY idx_tournees_motos_dates (moto_id, date_debut, date_fin),
  KEY idx_tournees_livreurs_dates (livreur_id, date_debut, date_fin),
  CONSTRAINT chk_tournees_dates CHECK (date_fin > date_debut),
  CONSTRAINT chk_tournees_distances CHECK (distance_km >= 0),
  CONSTRAINT chk_tournees_recettes CHECK (recette >= 0),
  CONSTRAINT chk_tournees_carburants CHECK (carburant >= 0),
  CONSTRAINT fk_tournees_livreurs FOREIGN KEY (livreur_id) REFERENCES livreurs(id),
  CONSTRAINT fk_tournees_motos FOREIGN KEY (moto_id) REFERENCES motos(id),
  CONSTRAINT fk_tournees_depots FOREIGN KEY (depot_id) REFERENCES depots(id),
  CONSTRAINT fk_tournees_zones_livraison FOREIGN KEY (zone_id) REFERENCES zones_livraison(id)
);

CREATE TABLE pannes (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  moto_id INT UNSIGNED NOT NULL,
  date_debut DATETIME NOT NULL,
  date_fin DATETIME NOT NULL,
  motif TEXT,
  PRIMARY KEY (id),
  KEY idx_pannes_motos_dates (moto_id, date_debut, date_fin),
  CONSTRAINT chk_pannes_dates CHECK (date_fin >= date_debut),
  CONSTRAINT fk_pannes_motos FOREIGN KEY (moto_id) REFERENCES motos(id)
);

CREATE TABLE versements_minimums (
  moto_id INT UNSIGNED NOT NULL,
  montant_min DECIMAL(12,2) NOT NULL,
  PRIMARY KEY (moto_id),
  CONSTRAINT chk_versements_minimums CHECK (montant_min >= 0),
  CONSTRAINT fk_versements_minimums_motos FOREIGN KEY (moto_id) REFERENCES motos(id)
);

CREATE TABLE parametres_salaires (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  date_effective DATE NOT NULL,
  taux_inferieur DECIMAL(5,4) NOT NULL,
  taux_superieur DECIMAL(5,4) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_parametres_salaires_date (date_effective),
  CONSTRAINT chk_parametres_salaires_taux_inferieur CHECK (taux_inferieur BETWEEN 0 AND 1),
  CONSTRAINT chk_parametres_salaires_taux_superieur CHECK (taux_superieur BETWEEN 0 AND 1)
);

CREATE TABLE salaires_journaliers (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  livreur_id INT UNSIGNED NOT NULL,
  moto_id INT UNSIGNED NOT NULL,
  date_jour DATE NOT NULL,
  versement DECIMAL(12,2) NOT NULL,
  minimum_applique DECIMAL(12,2) NOT NULL,
  taux_applique DECIMAL(5,4) NOT NULL,
  salaire DECIMAL(12,2) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_salaires_journaliers_livreurs_motos_jour (livreur_id, moto_id, date_jour),
  CONSTRAINT fk_salaires_journaliers_livreurs FOREIGN KEY (livreur_id) REFERENCES livreurs(id),
  CONSTRAINT fk_salaires_journaliers_motos FOREIGN KEY (moto_id) REFERENCES motos(id)
);

