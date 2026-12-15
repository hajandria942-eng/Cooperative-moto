-- MySQL 8.0+

-- 1. Liste journalière des motos, livreurs, kilomètres aller-retour, recettes et carburant.
SELECT DATE(t.date_debut) AS jour,
       m.immatriculation AS moto,
       CONCAT(l.nom, ' ', l.prenom) AS livreur,
       SUM(t.distance_km) AS km,
       SUM(t.recette) AS recette,
       SUM(t.carburant) AS carburant
FROM tournees t
JOIN motos m ON m.id = t.moto_id
JOIN livreurs l ON l.id = t.livreur_id
GROUP BY DATE(t.date_debut), m.id, l.id
ORDER BY jour, moto, livreur;

-- 2. Bénéfice total par moto (recette - carburant).
SELECT m.immatriculation AS moto,
       SUM(t.recette - t.carburant) AS benefice
FROM tournees t
JOIN motos m ON m.id = t.moto_id
GROUP BY m.id
ORDER BY benefice DESC;

-- 3. Bénéfice total par jour.
SELECT DATE(t.date_debut) AS jour,
       SUM(t.recette - t.carburant) AS benefice
FROM tournees t
GROUP BY DATE(t.date_debut)
ORDER BY jour;

-- 4. Tournée la plus rentable de chaque jour.
WITH classees AS (
  SELECT DATE(t.date_debut) AS jour,
         t.id AS tournee_id,
         m.immatriculation AS moto,
         CONCAT(l.nom, ' ', l.prenom) AS livreur,
         z.nom AS zone,
         t.recette - t.carburant AS benefice,
         ROW_NUMBER() OVER (
           PARTITION BY DATE(t.date_debut)
           ORDER BY t.recette - t.carburant DESC, t.id
         ) AS rang
  FROM tournees t
  JOIN motos m ON m.id = t.moto_id
  JOIN livreurs l ON l.id = t.livreur_id
  JOIN zones_livraison z ON z.id = t.zone_id
)
SELECT jour, tournee_id, moto, livreur, zone, benefice
FROM classees
WHERE rang = 1
ORDER BY jour;

-- 5. Motos non en panne à une date donnée.
SET @date_recherche = '2026-11-01';
SELECT m.id, m.immatriculation, m.modele
FROM moto m
WHERE NOT EXISTS (
  SELECT 1
  FROM panne p
  WHERE p.moto_id = m.id
    AND DATE(@date_recherche) BETWEEN DATE(p.date_debut) AND DATE(p.date_fin)
)
ORDER BY m.immatriculation;

-- 6. Jours de panne par moto et par mois, taux calculé sur 25 jours ouvrés.
SET @annee = 2026;
WITH RECURSIVE jours(jour) AS (
  SELECT CAST(CONCAT(@annee, '-01-01') AS DATE)
  UNION ALL
  SELECT DATE_ADD(jour, INTERVAL 1 DAY)
  FROM jours
  WHERE jour < CAST(CONCAT(@annee, '-12-31') AS DATE)
),
mois AS (
  SELECT DISTINCT DATE_FORMAT(jour, '%Y-%m') AS mois FROM jours
),
jours_panne AS (
  SELECT DISTINCT p.moto_id, j.jour, DATE_FORMAT(j.jour, '%Y-%m') AS mois
  FROM panne p
  JOIN jours j ON j.jour BETWEEN DATE(p.date_debut) AND DATE(p.date_fin)
),
totaux AS (
  SELECT moto_id, mois, COUNT(*) AS jours_panne
  FROM jours_panne
  GROUP BY moto_id, mois
)
SELECT m.immatriculation AS moto,
       mo.mois,
       COALESCE(t.jours_panne, 0) AS jours_panne,
       ROUND(COALESCE(t.jours_panne, 0) * 100.0 / 25.0, 2) AS taux_panne_pct
FROM moto m
CROSS JOIN mois mo
LEFT JOIN totaux t ON t.moto_id = m.id AND t.mois = mo.mois
ORDER BY mo.mois, m.immatriculation;
