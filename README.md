# La Trattoria - Application de gestion de restaurant
**SAE 3.01 REAL**

La Trattoria est une application Web développée avec Symfony permettant de gérer l'ensemble des opérations internes d'un restaurant : gestion des menus, des commandes, des réservations, des stocks et des utilisateurs.  
Le projet a été conçu pour être maintenable, sécurisé et adapté à un usage réel, avec un back-office complet et une interface claire.

## Sommaire

1. [Auteurs](#auteurs)
2. [Fonctionnalités principales](#Fonctionnalités-principales)
    - [Gestion des utilisateurs](#Gestion-des-utilisateurs)
    - [Gestion des plats et du menu](#Gestion-des-plats-et-du-menu)
    - [Gestion des commandes](#Gestion-des-commandes)
    - [Réservations](#Réservations)
    - [Gestion des stocks](#Gestion-des-stocks)
    - [Chatbot](#Chatbot)
3. [Guide d'utilisation](#Guide-dutilisation)
4. [Accès à l'application](#accès-à-lapplication)
    - [Démo en ligne](#démo-en-ligne)
5. [Utilisateurs test](#utilisateurs-test)
6. [Guide de Déploiement](#guide-de-déploiement)
    - [Récupération du code](#récupération-du-code-et-dépendances)
    - [Configuration de l'environnement](#configuration-de-lenvironnement)
    - [Base de données et Fixtures](#base-de-données-et-données-de-test)
    - [Permissions](#configuration-des-permissions)
    - [Configuration Apache](#configuration-apache)
7. [Scripts utilitaires](#scripts-utilitaires)

## Auteurs

- Noa RE
- Nathan GROSS
- Mathis JEUDI
- Antoine MATHIEU
- Raphael VERY

## Fonctionnalités principales

### Gestion des utilisateurs

- Authentification sécurisée (Symfony Security)
- Rôles disponibles :
  - **ROLE_ADMIN** : accès complet à l'administration
  - **ROLE_EMPLOYEE** : accès aux fonctionnalités opérationnelles
- Gestion des comptes via l'interface d'administration

### Gestion des plats et du menu

- CRUD complet sur les plats
- Gestion des catégories (entrées, plats, desserts, boissons…)
- Nom, prix, description

### Gestion des commandes

- Création de commandes
- Ajout de plats à la commande
- Suivi du statut (prise, en préparation, servi)
- Calcul automatique du total
- Association à une table

### Réservations

- Création et gestion des réservations
- Nombre de couverts, date, heure
- Consultation sous forme de liste(employé)
- Mailer pour confirmer la réservation

### Gestion des stocks
- Suivi des ingrédients
- Mise à jour automatique en fonction des commandes de plats
- Alertes de seuil

### Chatbot
- guider l’utilisateur vers différentes pages du site
- référer l’utilisateur aux serveurs du restaurant
- partager les informations d’une réservation (sur authentification)
- donner le nombre de places à une date - heure


## Guide d'utilisation

1. Connexion via les identifiants fournis ci-dessous
2. Accès au tableau de bord selon le rôle
3. Navigation via la navbar :
    - Plats (public)
    - Catégories (public)
    - Commandes (employé)
    - Réservations (employé)
    - Espace Employé (employé)
    - Espace Administrateur (admin)
4. Création / modification / suppression des éléments via les formulaires Symfony

## Accès à l'application

Le site est déployé sur une machine virtuelle de l'IUT.

**URL d'accès (Interne/VPN)** : `http://10.31.33.2/`

### Démo en ligne

Une démo publique tourne sur Render, avec l'offre gratuite. Elle est décrite par `render.yaml` : sur Render,
**New → Blueprint** sur ce dépôt la crée, puis chaque push sur la branche la redéploie.

- Comptes : `admin@demo.fr` (admin) et `employe@demo.fr` (employé), mot de passe `demo`.
- Sans visite pendant 15 minutes, le service s'endort et met environ une minute à se réveiller.
- La base est un fichier SQLite construit au build à partir des fixtures. À chaque démarrage puis toutes les heures,
  elle repart de zéro et `app:demo:seed` y ajoute les comptes de démo, des commandes et des réservations autour du jour.

Pour lancer la même image en local :
```bash
docker build -t trattoria-demo .
docker run --rm -p 8080:10000 -e APP_SECRET=un-secret-local trattoria-demo
```


## Utilisateurs test

| Prénom / Nom       | Email            | Mot de passe | Rôles         |
|--------------------|------------------|--------------|---------------|
| Philippe Etchebest | root@example.com | q$5:Y6?~_45H4vrm(;cP2!vpDiNT2n47sT7SZV=         | ROLE_ADMIN    |
| Eloy Spinnler      | user@example.com | test         | ROLE_EMPLOYEE |


## Guide de déploiement

Voici les étapes détaillées pour déployer ce projet sur un environnement serveur vierge (type VM IUT Ubuntu avec PHP 8.4
et MariaDB).

### Récupération du code et dépendances

```bash
git clone https://iut-info.univ-reims.fr/gitlab/re0055/sae3.01.real.git
cd la-trattoria
composer install --no-dev --optimize-autoloader
```
Pour le CSS en production:
```bash
php bin/console assets:install
php bin/console asset-map:compile

```
### Configuration de l'environnement

Créer un fichier `.env.local` pour surcharger la configuration de production :
```bash
cp .env .env.local
```

Y insérer et remplacer si nécessaire les configurations spécifiques au serveur :
```ini
APP_ENV=prod
APP_DEBUG=0
DATABASE_URL="mysql://sae301:sae301@127.0.0.1:3306/la_trattoria?serverVersion=10.2.25-MariaDB&charset=utf8mb4"
MAILER_DSN=smtp://utilisateur:mot-de-passe-application@smtp.gmail.com:587
```

### Base de données et données de test

Commandes pour initialiser la structure et charger les données (Fixtures).
```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate --no-interaction
```

Note : Nécessite d'avoir fait un `composer install` sans le `--no-dev` au préalable pour charger les modules requis,
puis revenir à l'installation version prod.
```bash
composer install
APP_ENV=dev php bin/console doctrine:fixtures:load --no-interaction
composer install --no-dev --optimize-autoloader
```

### Configuration des permissions

Mise en place des ACL pour autoriser Apache (www-data) et l'utilisateur courant à écrire dans les logs et le cache, tout
en bloquant les autres utilisateurs.

Reset des droits et mise en place des ACL
```bash
sudo chmod -R 775 var/
sudo setfacl -R -m u:www-data:rwX -m u:sae301:rwX var
sudo setfacl -dR -m u:www-data:rwX -m u:sae301:rwX var
```

Sécurisation contre les autres utilisateurs de la VM
```bash
sudo chmod -R o-rx var/
```

### Configuration Apache

Le projet doit pointer vers le dossier `/public` pour être sécurisé.

```bash
nano /etc/apache2/sites-available/la-trattoria.conf
```

```apacheconf
<VirtualHost *:80>
    DocumentRoot /var/www/html/la-trattoria/public

    <Directory /var/www/html/la-trattoria/public>
        AllowOverride All
        Require all granted
        FallbackResource /index.php
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/error.log
    CustomLog ${APACHE_LOG_DIR}/access.log combined
</VirtualHost>
```

Activation :
```bash
sudo a2dissite 000-default.conf
sudo a2ensite la-trattoria.conf
sudo systemctl restart apache2
```

## Scripts utilitaires

Script permettant de lancer le serveur localement
```bash
composer start
```

Script permettant de tester les erreurs de formatage du code, PHP et TWIG. Permet également de lancer les tests
unitaires de codeception.
```bash
composer test
```

Script permettant de corriger les erreurs de formatage du code, PHP et TWIG
```bash
composer fix
```

Script permettant de générer la base de données avec ses fixtures
```bash
composer db
```
