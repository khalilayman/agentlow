# AgentFlow

Application PHP **MVC vanilla** (sans framework) qui simule l’orchestration d’agents IA — **aucun appel à une API d’IA réelle**.

## Prérequis côté serveur (Debian + Apache)

| Composant | Rôle |
|-----------|------|
| Debian (12+ recommandé) | Hôte |
| Apache 2.4 | HTTP, `DocumentRoot` → `public/` |
| PHP 8.2+ | Runtime (`php-fpm` ou `libapache2-mod-php`) |
| Extensions PHP | `pdo`, `pdo_mysql`, `mbstring`, `json` |
| MariaDB ou MySQL | Persistance |

## Installation des paquets (exemple Debian)

```bash
sudo apt update
sudo apt install -y apache2 mariadb-server php php-fpm php-mysql php-mbstring libapache2-mod-php
```

Activer les modules utiles :

```bash
sudo a2enmod rewrite
sudo systemctl restart apache2
```

## Base de données

1. Créer un utilisateur et une base (exemple) :

```sql
CREATE DATABASE agentflow CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'agentflow'@'localhost' IDENTIFIED BY 'change_me';
GRANT ALL PRIVILEGES ON agentflow.* TO 'agentflow'@'localhost';
FLUSH PRIVILEGES;
```

2. Initialiser le schéma :

```bash
sudo mysql < docs/schema.sql
```

(Ajustez si vous utilisez un client distant : `mysql -h ... -u root -p < docs/schema.sql`.)

## Configuration applicative

```bash
cp .env.example .env
nano .env   # DB_HOST, DB_NAME, DB_USER, DB_PASS
```

Le fichier `.env` est lu depuis la **racine du dépôt** (parent de `public/`). Ne commitez pas `.env`.

## Déploiement Apache

1. Placer le dépôt sur le serveur, par ex. `/var/www/agentflow`.
2. Pointer le `DocumentRoot` du VirtualHost vers **`/var/www/agentflow/public`**.
3. Ajuster les permissions (Apache doit lire les fichiers ; l’utilisateur du service ne doit pas être propriétaire de tout le dépôt si vous versionnez avec Git).

Exemple de VirtualHost : voir `docs/apache-agentflow.conf`.

Après modification :

```bash
sudo a2ensite agentflow.conf
sudo systemctl reload apache2
```

### `mod_rewrite`

Le fichier `public/.htaccess` redirige les URL « propres » vers `index.php`. Assurez-vous que `AllowOverride All` (ou au minimum `FileInfo`) est défini sur le répertoire `public` pour que `.htaccess` soit pris en compte.

## Parcours de test minimal

1. Ouvrir dans le navigateur l’URL du vhost (ex. `http://agentflow.local/` ou l’IP de la VM).
2. Liste des agents → **Nouvel agent** → créer avec un modèle du `<select>`.
3. Sur la fiche agent, lancer un run avec un texte d’entrée → redirection vers le détail du run.
4. Le statut passe de `queued` à `done` au premier affichage du détail (simulation).
5. Tester **Mode compact** / **Mode confortable** (cookie `ui_mode`, 7 jours).
6. Vérifier une **404** (`/index.php?path=/inconnu` ou route inexistante) et une **400** (formulaire invalide).

## Organisation du dépôt

- `public/` — point d’entrée `index.php`, `.htaccess`, `assets/`
- `src/Config/` — configuration (modèles simulés, BDD, prompt par défaut)
- `src/Controller/` — contrôleurs MVC
- `src/Model/` — accès données + logique de simulation
- `src/View/` — vues HTML (échappement XSS via `e()`)
- `docs/schema.sql` — schéma SQL
- `docs/apache-agentflow.conf` — exemple VirtualHost

## Démonstration vidéo

Enregistrer une courte démo montrant l’application **déployée sur la VM** : navigation agents, création, run, historique, bascule d’affichage.
