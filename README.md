# Cooperative-moto

## Tables MySQL

Les noms de toutes les tables sont au pluriel :

- `motos`, `livreurs`, `depots`, `zones_livraison`
- `distances_trajets`, `tournees`, `pannes`
- `versements_minimums`, `parametres_salaires`, `salaires_journaliers`

La table `tournees` contient `date_debut`, `date_fin`, `recette`, `carburant`,
`moto_id`, `livreur_id`, `depot_id`, `zone_id` et `distance_km`.

Le MCD et le MLD sont dans [database/schema.pdf](database/schema.pdf).

```sql
CREATE DATABASE coop_moto;
```

Depuis la racine du projet, créer les tables puis insérer les données dans une
base vide :

```sh
mysql -u root -p coop_moto < database/create_tables.sql
mysql -u root -p coop_moto < database/insert_data.sql
```

Si une base contient déjà l'ancien schéma singulier, sauvegarde-la puis
réimporte ces scripts dans une base vide; `create_tables.sql` n'est pas un
script de migration.

## Pannes

- Saisir une panne : `GET /pannes/nouvelle`
- Voir les motos disponibles à une date : `GET /motos/disponibles?date=AAAA-MM-JJ`
- Voir le taux mensuel par moto : `GET /rapports/taux-pannes?annee=2026`

Le taux compte les dates calendaires de panne (bornes incluses), même quand une
période traverse plusieurs mois, puis le rapporte à 25 jours ouvrés par mois.

## Salaires journaliers

- Configurer le versement minimum par moto : `/versements-minimums`
- Modifier les taux avec une date d’effet : `/parametres-salaires`
- Calculer et afficher les salaires d’une journée : `/salaires`

Le versement pris en compte est la somme des recettes de chaque moto pour la
journée. Ce total est appliqué à chaque livreur ayant conduit cette moto ce
jour-là. Les salaires sont enregistrés avec leur minimum et leur taux appliqués;
un nouveau calcul ne modifie pas les salaires déjà enregistrés.
