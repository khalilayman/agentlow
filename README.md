# AgentFlow

Application PHP **MVC vanilla** (sans framework) qui simule l’orchestration d’agents IA. **Aucune API d’IA réelle** : exécutions et réponses sont simulées côté serveur.

## Contenu du dépôt

- Code source et documentation Markdown (ce fichier)
- Fichiers de configuration Apache d’exemple (`docs/apache-agentflow.conf`, `public/.htaccess`)
- Schéma SQL d’initialisation (`docs/schema.sql`)

| Répertoire / fichier | Rôle |
|---------------------|------|
| `public/` | Front controller `index.php`, `.htaccess`, fichiers statiques (`assets/`) |
| `src/Controller/` | Contrôleurs : requête → modèle → choix de la vue |
| `src/Model/` | Accès MySQL/MariaDB + logique métier (simulation des runs) |
| `src/View/` | Vues HTML ; échappement XSS via `e()` |
| `src/Config/` | Liste des modèles simulés, BDD, prompt par défaut |
| `docs/schema.sql` | Création de la base et des tables |
| `docs/apache-agentflow.conf` | Exemple de VirtualHost |
| `.env.example` | Modèle de variables d’environnement (à copier en `.env`) |

## Prérequis (serveur Debian)

| Composant | Version / détail |
|-----------|------------------|
| Debian | 12 (Bookworm) ou plus récent, recommandé |
| Apache | 2.4 |
| PHP | 8.2 ou supérieur (`libapache2-mod-php` ou PHP-FPM + configuration associée) |
| Extensions PHP | `pdo`, `pdo_mysql`, `mbstring`, `json` |
| Base de données | MariaDB ou MySQL |

## Installation des paquets (Debian)

```bash
sudo apt update
sudo apt install -y apache2 mariadb-server php php-mysql php-mbstring libapache2-mod-php
```

Pour des URLs « propres » via `.htaccess`, activer la réécriture :

```bash
sudo a2enmod rewrite
sudo systemctl restart apache2
```

*(Avec PHP-FPM plutôt que `libapache2-mod-php`, installez `php-fpm` et adaptez le VirtualHost ; l’exemple fourni cible le module PHP Apache classique.)*

## Initialisation de la base de données

Le fichier `docs/schema.sql` crée la base `agentflow` (si besoin) et les tables `agents` et `runs`.

**Option A — import direct en tant que root (simple, environnement de dev / VM de cours) :**

```bash
cd /chemin/vers/agentflow
sudo mysql < docs/schema.sql
```

*Ensuite : remplir `.env` avec un utilisateur SQL ayant les droits sur `agentflow`. En secours sur une VM de test uniquement, le compte `root` peut suffire ; sinon utiliser l’option B.*

**Option B — utilisateur applicatif dédié (recommandé en production) :**

1. Importer le schéma en tant que root (crée la base et les tables) :

```bash
cd /chemin/vers/agentflow
sudo mysql < docs/schema.sql
```

2. Créer l’utilisateur MySQL/MariaDB et lui donner les droits sur `agentflow` (à exécuter en `root` SQL, par ex. `sudo mysql`) :

```sql
CREATE USER 'agentflow'@'localhost' IDENTIFIED BY 'change_me';
GRANT ALL PRIVILEGES ON agentflow.* TO 'agentflow'@'localhost';
FLUSH PRIVILEGES;
```

3. Dans `.env`, utiliser `DB_USER=agentflow` et le mot de passe défini ci-dessus.

*Si l’utilisateur existe déjà, ne refaire que les `GRANT` ou ignorer cette étape.*

## Configuration applicative

À la **racine du dépôt** (parent de `public/`) :

```bash
cp .env.example .env
nano .env
```

Renseigner au minimum : `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`.  
Ne pas versionner `.env` (déjà ignoré par Git si `.gitignore` est correct).

## Déploiement Apache (VirtualHost)

1. Copier le projet sur la machine, par exemple `/var/www/agentflow`.
2. Copier ou fusionner `docs/apache-agentflow.conf` vers `/etc/apache2/sites-available/agentflow.conf`.
3. Adapter dans le fichier :
   - `ServerName` (ou l’IP utilisée pour les tests) ;
   - `DocumentRoot` et le bloc `<Directory>` : doivent pointer vers **`.../public`**, pas la racine du dépôt.
4. Droits d’accès typiques (lecture pour le serveur web) :

```bash
sudo chown -R root:www-data /var/www/agentflow
sudo find /var/www/agentflow -type d -exec chmod 755 {} \;
sudo find /var/www/agentflow -type f -exec chmod 644 {} \;
```

5. Activer le site et recharger Apache :

```bash
sudo a2ensite agentflow.conf
sudo systemctl reload apache2
```

### `mod_rewrite` et `.htaccess`

`sites-available` doit autoriser `AllowOverride All` sur le répertoire `public` (voir l’exemple dans `docs/apache-agentflow.conf`).  
Le fichier `public/.htaccess` envoie les requêtes vers `index.php` lorsque le fichier demandé n’existe pas.

Sans réécriture, l’application reste utilisable via des URL en **query string** (`index.php?path=/agents`, etc.), générées par l’application.

## Fonctionnalités vérifiées (parcours de test)

À exécuter sur l’URL du vhost (ex. `http://agentflow.local/` ou `http://<IP_VM>/`).

1. **Redirection** : la racine `/` redirige vers la liste des agents.
2. **Agents** : `GET /agents` ; création via `GET /agents/new` puis `POST /agents/create` (modèle choisi dans un `<select>` alimenté par `src/Config/models.php`).
3. **Runs** : depuis la fiche agent, lancer un run ; `POST /runs/create` redirige vers le détail ; `GET /runs/show?id=...` : le run passe de `queued` à `done` au premier affichage (simulation) ; `rendered_prompt` et `result_text` sont renseignés.
4. **Historique** : `GET /runs` liste les exécutions.
5. **HTTP** : **Mode compact** / **Mode confortable** — cookie `ui_mode`, durée 7 jours, classes CSS différentes.
6. **Codes HTTP** : **404** pour ressource ou id invalide selon les cas ; **400** pour soumission de formulaire invalide ; **redirections** après les POST (en-tête `Location`).

## Routes (rappel)

| Méthode | Chemin (conceptuel) | Rôle |
|---------|---------------------|------|
| GET | `/agents` | Liste des agents |
| GET | `/agents/new` | Formulaire de création |
| POST | `/agents/create` | Création d’un agent |
| GET | `/agents/show?id=…` | Détail + lancement d’un run |
| POST | `/runs/create` | Création d’un run |
| GET | `/runs` | Liste des runs |
| GET | `/runs/show?id=…` | Détail d’un run |
| GET | `/settings/ui-mode` | Bascule UI (cookie) |

---
