# Cooperative-moto

## Tables MySQL

Les noms de toutes les tables sont au pluriel :

- `motos`, `livreurs`, `depots`, `zones_livraison`
- `distances_trajets`, `tournees`, `pannes`
- `versements_minimums`, `parametres_salaires`, `salaires_journaliers`

La table `tournees` contient `date_debut`, `date_fin`, `recette`, `carburant`,
`moto_id`, `livreur_id`, `depot_id`, `zone_id` et `distance_km`.

Le MCD et le MLD sont dans [database/schema.pdf](database/schema.pdf).

Connecté à MySQL comme administrateur (`root`), créer la base et l'utilisateur
(remplacer `change-me` par un mot de passe personnel) :

```sql
CREATE DATABASE coop_moto;
CREATE USER 'coop_moto'@'localhost' IDENTIFIED BY 'change-me';
GRANT ALL PRIVILEGES ON coop_moto.* TO 'coop_moto'@'localhost';
```

Depuis la racine du projet, créer les tables puis insérer les données dans une
base vide :

```sh
mysql -u coop_moto -p coop_moto < database/create_tables.sql
mysql -u coop_moto -p coop_moto < database/insert_data.sql
```

Si une base contient déjà l'ancien schéma singulier, sauvegarde-la puis
réimporte ces scripts dans une base vide; `create_tables.sql` n'est pas un
script de migration.