# Hexashop — TD E-commerce FlightPHP, partie 1

## Prérequis
- PHP 8.1 ou supérieur avec PDO_SQLite
- Composer
- Extension SQLite de PHP

## Installation
Depuis la racine du projet :

```bash
composer install
php -S localhost:8000 -t public
```

Ouvrir ensuite http://localhost:8000.

La base `data/shop.db` est déjà fournie. Pour la reconstruire :

```bash
sqlite3 data/shop.db < sql/schema.sql
```

## Routes
- `/` : accueil
- `/produits` : tous les produits
- `/categorie/1` : produits d'une catégorie (1 = Femmes, 2 = Hommes, 3 = Enfants, 4 = Accessoires)
- `/produit/5` : fiche produit

## Organisation
- `public/` : point d'entrée, CSS et images
- `app/models/` : accès aux données SQLite
- `app/views/` : vues et éléments communs
- `sql/schema.sql` : création des tables et données de départ
- `data/shop.db` : base SQLite

## À personnaliser avant le rendu
Compléter le journal avec les vrais noms, date, groupe, URL Git et commits. Le journal contient un exemple de prompt IA correspondant à la demande réelle de réalisation de cette base de projet ; ajoutez vos propres vérifications et explications personnelles. Ne pas inventer les commits ou les contributions individuelles.
