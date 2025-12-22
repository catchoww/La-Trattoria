# SAE 3.01 REAL

## Auteurs

- Noa RE
- Nathan GROSS
- Mathis JEUDI
- Antoine MATHIEU
- Raphael VERY

## Utilisateurs test

| Prénom / Nom       | Email            | Mot de passe | Rôles      |
|--------------------|------------------|--------------|------------|
| Philippe Etchebest | root@example.com | test         | ROLE_ADMIN |
| Eloy Spinnler      | user@example.com | test         | ROLE_USER  |

## Installation / Configuration

### Scripts

Script permettant de lancer le serveur à l'adresse : https://127.0.0.1:8000
```shell
composer start
```

Script permettant de tester les erreurs de formatage du code, PHP et TWIG. Permet également de lancer les tests
unitaires de codeception.
```shell
composer test
```

Script permettant de corriger les erreurs de formatage du code, PHP et TWIG
```shell
composer fix
```

