# Déploiement sur LWS

Checklist de mise en production de la plateforme événementielle.

> **Base de données** : l'application fonctionne avec **SQLite** (recommandé,
> aucune base MySQL à créer) ou **MySQL** (option). Les deux pilotes sont
> configurés dans `config/config.local.php`.

---

## 1. Préparer l'hébergement dans le panneau LWS

1. **Version PHP** : choisir PHP **8.1 ou supérieur** (8.2/8.3 recommandé).
2. Vérifier que les extensions suivantes sont actives :
   - `pdo_sqlite` + `sqlite3` (mode SQLite)
   - `pdo_mysql` (uniquement si vous choisissez MySQL)
   - `mbstring`
   - `gd` (compression des images)
   - `fileinfo`
   - `openssl`
3. **SSL** : activer le certificat (Let's Encrypt) sur le domaine et forcer le HTTPS.

Avec SQLite, **aucune base ni utilisateur MySQL n'est nécessaire** : l'application
lit et écrit un simple fichier `storage/database.sqlite`.

---

## 2. Créer la base SQLite (sur votre ordinateur)

LWS Perso n'offre ni Terminal ni SSH : générez la base en local, puis envoyez-la
avec le reste des fichiers.

```bash
# À la racine du projet : crée storage/database.sqlite
php deploy/init-sqlite.php
```

Options utiles :

```bash
php deploy/init-sqlite.php --output=/tmp/evenementielle.sqlite   # autre emplacement
php deploy/init-sqlite.php --force                               # recrée une base existante
```

La base générée contient le schéma complet et le compte administrateur :

> `admin@admin.com` / `admin123` — **changez ce mot de passe immédiatement**.

Pour repartir d'une base vierge plus tard, relancez simplement la commande avec
`--force` (les données existantes sont alors perdues).

> Alternative MySQL : voir la section 10.

---

## 3. Envoyer les fichiers

### Option A (recommandée) : racine web = dossier `public`

Dans le panneau LWS, faire pointer la racine du site sur le dossier **`public/`**.
Les dossiers `app/`, `config/`, `views/` et `storage/` ne sont alors pas accessibles
depuis le web, ce qui est le plus sûr.

### Option B : tout uploader à la racine (`public_html`)

Si LWS ne permet pas de changer la racine (cas des sous-domaines LWS : la racine
du sous-domaine est le dossier du projet) :

1. Envoyer tout le projet dans `public_html/` (FTP/FileZilla ou gestionnaire de fichiers).
2. Le fichier `index.php` **à la racine** délègue au front controller `public/index.php`.
3. Le `.htaccess` racine envoie toutes les URLs non physiques vers `index.php`
   (`FallbackResource` + `RewriteRule ... [END]`), et bloque l'accès à
   `app/`, `config/`, `views/`, `storage/`, `deploy/` et aux fichiers `.sql` / `.sqlite`.
4. Les assets et uploads doivent être accessibles depuis la racine. Créer deux liens
   symboliques (ou copies) :

   ```bash
   ln -s public/assets assets
   ln -s public/uploads uploads
   ```

   Sans SSH, créer ces liens avec un petit script PHP exécuté une fois
   (`symlink(__DIR__.'/public/assets', __DIR__.'/assets)`), ou copier les dossiers.

> ⚠️ Ne pas utiliser `RewriteRule ^(.*)$ public/$1` : sur certains hébergements
> mutualisés, cette réécriture relative boucle (erreur 500 « internal redirects »).

> ⚠️ Ne jamais envoyer `config/config.local.php` de développement.
> Utiliser l'archive générée par `deploy/build-lws.sh`, qui l'exclut et inclut
> une base SQLite vierge.

---

## 4. Configurer l'application

Le mode **SQLite est actif par défaut** : l'archive fonctionne sans aucun
fichier de configuration supplémentaire. Pour personnaliser l'adresse du site,
les emails ou les permissions, créer sur le serveur le fichier
**`config/config.local.php`** (à partir de `config/config.local.example.php`).

### Mode SQLite (par défaut, recommandé)

```php
<?php
return [
    'app' => [
        'debug'    => false,                    // OBLIGATOIRE en production
        'base_url' => null,                     // null = détection auto
        'url'      => 'https://www.mon-domaine.fr',
        'timezone' => 'Europe/Paris',
    ],
    'db' => [
        'driver'      => 'sqlite',
        'sqlite_path' => dirname(__DIR__) . '/storage/database.sqlite',
    ],
    'mail' => [
        'enabled'   => false,
        'from'      => 'no-reply@mon-domaine.fr',
        'from_name' => 'Plateforme Événementielle',
    ],
];
```

- `app.debug` doit être **`false`** (sinon les erreurs PHP sont visibles).
- `app.base_url` : laisser `null` sauf si le site est dans un sous-dossier ou si les
  liens/assets sont cassés (ex. `'/evenementielle'`).
- `app.url` : adresse publique complète, utilisée dans les emails.
- `mail.enabled` : passer à `true` seulement après avoir créé une boîte email chez LWS.
  Si `false` en production, le lien de réinitialisation **n'est jamais affiché**.

### Mode MySQL (option)

```php
    'db' => [
        'driver'  => 'mysql',
        'host'    => 'localhost',
        'name'    => 'prefixe_evenementielle',
        'user'    => 'prefixe_utilisateur',
        'pass'    => 'MOT_DE_PASSE_MYSQL',
        'charset' => 'utf8mb4',
    ],
```

---

## 5. Permissions (FTP / gestionnaire de fichiers)

| Élément | Permission |
|---|---|
| Dossiers | `755` |
| Fichiers | `644` |
| `storage/` (dossier de la base SQLite) | `775` si PHP doit y écrire |
| `storage/database.sqlite` | `664` (ou `775` selon l'hébergeur) |
| `public/uploads/` et ses sous-dossiers | `755` (ou `775` si nécessaire) |
| `storage/logs/` | `755` (ou `775` si nécessaire) |

SQLite doit pouvoir **écrire dans le dossier `storage/`** (fichiers `-wal` / `-shm`)
et **modifier `database.sqlite`**. Si l'application affiche « base de données
introuvable » ou une erreur d'écriture, passer `storage/` en `775`.

Si l'upload d'images échoue : passer `public/uploads` en `775`, puis tester à nouveau.

---

## 6. Sécurité après déploiement

- [ ] `app.debug = false`
- [ ] Mot de passe du compte `admin@admin.com` changé (ou compte supprimé)
- [ ] HTTPS actif + redirection décommentée dans `.htaccess` à la racine
- [ ] `config/config.local.php` non accessible depuis le navigateur
  (tester `https://domaine/config/config.local.php` → doit renvoyer 403/404)
- [ ] `database.sqlite` / `database.sqlite.sql` inaccessibles depuis le web
  (tester `https://domaine/storage/database.sqlite` → doit renvoyer 403/404)
- [ ] Accès `https://domaine/app/`, `/views/` et `/deploy/` bloqué
- [ ] Exécution PHP bloquée dans `public/uploads/` (fichier `.htaccess` fourni)
- [ ] Sauvegarde régulière : `storage/database.sqlite` (et ses fichiers `-wal`/`-shm`)
  + dossier `public/uploads/`

---

## 7. Tests fonctionnels

1. Page d'accueil : `https://domaine/`
2. Inscription / connexion admin
3. Création d'un événement + publication
4. Page publique : `/e/{url}`
5. RSVP via `/invitation/{code}`
6. Upload d'une photo de couverture et galerie
7. Livre d'or
8. Check-in et export CSV des invités
9. Mot de passe oublié (si `mail.enabled = true`, vérifier la réception de l'email)

---

## 8. Dépannage

| Problème | Cause / solution |
|---|---|
| Erreur 500 | Consulter `storage/logs/php-error.log` ou les logs LWS ; souvent `storage/` non inscriptible ou `config.local.php` invalide. |
| « Base de données introuvable » | `storage/database.sqlite` absent ou chemin `sqlite_path` incorrect. |
| Erreur d'écriture SQLite (`readonly database` / `unable to open`) | Permissions de `storage/` et du fichier `.sqlite` (voir section 5). |
| CSS/JS/images en 404 | Renseigner `app.base_url` (ex. `'/evenementielle'`) ou vérifier la racine web. |
| « Connexion à la base impossible » (MySQL) | Vérifier hôte / nom / utilisateur / mot de passe dans `config.local.php`. |
| Upload d'images impossible | Permissions de `public/uploads/` + extension `gd` active. |
| Email non reçu | Créer la boîte chez LWS, renseigner `mail.from` sur le domaine, vérifier les spams ; sinon laisser `mail.enabled = false`. |
| Boucle de redirection | La racine web pointe déjà sur `public/` : retirer le `.htaccess` racine ou ne pas l'utiliser. |

---

## 9. Générer l'archive de déploiement

Un script est fourni pour créer un ZIP propre (sans config locale ni uploads de test) :

```bash
bash deploy/build-lws.sh
# Génère ../evenementielle-lws.zip
```

L'archive contient une **base SQLite vierge** (`storage/database.sqlite`).
Contenu exclu : `config/config.local.php`, images de test dans `public/uploads/`,
logs et fichiers temporaires.

---

## 10. Option MySQL (si une base est disponible)

1. Créer une base + un utilisateur dans le panneau **MySQL** de LWS.
2. Ouvrir **phpMyAdmin**, sélectionner la base.
3. Onglet **Importer** → choisir `database.sql` → exécuter.
4. Renseigner les identifiants dans `config.local.php` avec `'driver' => 'mysql'`.

Le fichier ne contient pas de `CREATE DATABASE` / `USE` (commentés), il s'importe
donc directement dans la base sélectionnée. Un compte admin est également créé :
`admin@admin.com` / `admin123` (à changer immédiatement).

> Dans ce mode, pensez à sauvegarder la base MySQL en plus de `public/uploads/`.
