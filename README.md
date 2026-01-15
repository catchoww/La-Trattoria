# SAE 3.01 REAL

Bienvenue sur le dépôt du projet La Trattoria. Cette application Web permet la gestion des commandes et des menus d'un
restaurant.

## Sommaire

1. [Auteurs](#auteurs)
2. [Accès à l'application](#accès-à-lapplication)
3. [Utilisateurs test](#utilisateurs-test)
4. [Guide de Déploiement](#guide-de-déploiement)
    - [Récupération du code](#récupération-du-code-et-dépendances)
    - [Configuration de l'environnement](#configuration-de-lenvironnement)
    - [Base de données et Fixtures](#base-de-données-et-données-de-test)
    - [Permissions](#configuration-des-permissions)
    - [Configuration Apache](#configuration-apache)
5. [Scripts utilitaires](#scripts-utilitaires)

## Auteurs

- Noa RE
- Nathan GROSS
- Mathis JEUDI
- Antoine MATHIEU
- Raphael VERY

## Accès à l'application

Le site est déployé sur une machine virtuelle de l'IUT.

**URL d'accès (Interne/VPN)** : `http://10.31.33.2/`


## Utilisateurs test

| Prénom / Nom       | Email            | Mot de passe | Rôles      |
|--------------------|------------------|--------------|------------|
| Philippe Etchebest | root@example.com | test         | ROLE_ADMIN |
| Eloy Spinnler      | user@example.com | test         | ROLE_USER  |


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
MAILER_DSN=smtp://grossnathan293@gmail.com:jlqgifvjzooxiqry@smtp.gmail.com:587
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
