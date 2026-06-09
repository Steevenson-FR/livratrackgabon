# Guide d'installation - LivraTrack Gabon

## Objectif

LivraTrack Gabon est une application PHP MVC de suivi des livraisons. Elle propose trois espaces connectes : responsable logistique, livreur et client.

Fonctionnalites principales :

- authentification par role ;
- tableau de bord responsable avec statistiques ;
- gestion des clients, livreurs et livraisons ;
- creation publique de comptes client et livreur ;
- modification des clients, livreurs et livraisons ;
- affectation des livraisons aux livreurs ;
- mise a jour des etapes par le livreur ;
- suivi client avec actualisation automatique ;
- alertes de retard ;
- recherche par numero, client, livreur, statut, zone et dates.

## Installation avec XAMPP

1. Copier le dossier du projet dans :

   ```text
   C:\xamp\htdocs\livratrack-gabon
   ```

2. Demarrer Apache et MySQL depuis XAMPP.

3. Ouvrir phpMyAdmin :

   ```text
   http://localhost/phpmyadmin/
   ```

4. Importer le fichier `database.sql`.

5. Ouvrir l'application :

   ```text
   http://localhost/livratrack-gabon/public/
   ```

## Comptes de demonstration

Tous les comptes utilisent le mot de passe :

```text
admin123
```

Comptes disponibles :

```text
responsable
livreur1
livreur2
client1
client2
```

## Configuration MySQL

La connexion est centralisee dans `config/database.php`.

```php
return [
    'host' => 'localhost',
    'database' => 'livratrack_gabon',
    'user' => 'root',
    'password' => '',
    'charset' => 'utf8mb4',
];
```

Ces valeurs correspondent a la configuration par defaut de XAMPP.

## Structure MVC

```text
app/
  Controllers/
  Core/
  Models/
  views/
config/
public/
  assets/
routes/
database.sql
```

## Test rapide

1. Se connecter avec `responsable / admin123`.
2. Creer un client et un livreur.
3. Modifier un client, un livreur et une livraison.
4. Creer une livraison et verifier son numero `LTG-YYYY-000X`.
5. Filtrer les livraisons par statut, zone et date.
6. Se connecter avec `livreur1 / admin123`.
7. Ajouter une etape de livraison.
8. Se connecter avec `client1 / admin123`.
9. Ouvrir le detail du colis et verifier la mise a jour automatique.
10. Tester la page d'accueil et la creation de comptes client/livreur.
