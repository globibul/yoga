# Déploiement du site yoga

Le site est dans le dossier `yoga/`. Le fichier `.github/workflows/deploy.yml`
l'envoie automatiquement sur l'hébergeur, par FTP, **à chaque push sur `main`
qui modifie `yoga/`**. On peut aussi le lancer à la main : onglet **Actions** →
« Déployer le site yoga » → **Run workflow**.

Tant que les 4 secrets ci-dessous ne sont pas renseignés, le déploiement **échoue
(en rouge)** et n'envoie rien. L'étape « Diagnostic des réglages FTP » indique
quels secrets sont trouvés (`true`) ou absents (`false`), sans afficher leurs valeurs.

Outil utilisé : [SamKirkland/FTP-Deploy-Action](https://github.com/SamKirkland/FTP-Deploy-Action), version v4.4.0.

## 1. Réglages à faire une fois dans GitHub

Dans le dépôt : **Settings → Secrets and variables → Actions**.

### Onglet « Secrets » (New repository secret)

| Nom | Valeur | Exemple |
|---|---|---|
| `FTP_SERVER` | Adresse du serveur FTP (fournie par l'hébergeur) | `ftp.exemple.fr` |
| `FTP_USERNAME` | Identifiant FTP | |
| `FTP_PASSWORD` | Mot de passe FTP | |
| `FTP_SERVER_DIR` | Dossier de destination sur le serveur, **terminé par `/`** | `www/yoga/` ou `public_html/yoga/` (selon l'hébergeur) |

Ne mettez jamais ces valeurs dans un fichier du dépôt, ni dans une conversation.

### Onglet « Variables » (facultatif)

| Nom | Valeur par défaut | Quand la changer |
|---|---|---|
| `FTP_PROTOCOL` | `ftp` | Mettre `ftps` (FTP chiffré, plus sûr) si l'hébergeur l'accepte |
| `FTP_PORT` | `21` | Si l'hébergeur indique un autre port |

## 2. Préparer le serveur (une seule fois)

Le déploiement envoie les fichiers, mais ne touche ni à la base de données ni à `config.php`.

Tant que la base et `config.php` ne sont pas en place, le site s'affiche normalement, mais le formulaire de contact répond « Un problème technique empêche l'envoi » et invite à écrire par e-mail.

1. Créer une base MySQL dans le panneau de l'hébergeur.
2. Dans phpMyAdmin, exécuter le contenu de `yoga/sql/schema.sql`.
3. Sur le serveur, dans le dossier du site, copier `config.example.php` sous le nom `config.php` et le remplir.
4. Ouvrir `…/yoga/admin.php` pour créer le mot de passe admin, et coller la ligne obtenue dans `config.php`.

## 3. Ce que le déploiement envoie

- **Envoyé :** tout le contenu de `yoga/`.
- **Jamais envoyé ni supprimé :** `config.php`, `README.md`, le dossier `sql/`.
- Le premier envoi transfère tout. Les suivants n'envoient que les fichiers modifiés,
  grâce au fichier `.ftp-deploy-sync-state.json` que l'outil dépose sur le serveur.
- Un fichier supprimé du dépôt est aussi supprimé du serveur.

## 4. Vérifier un déploiement

Onglet **Actions** du dépôt : chaque déploiement y apparaît, en vert s'il a réussi,
en rouge sinon. Cliquez dessus pour lire le détail en cas d'erreur
(mauvais identifiant, protocole refusé, dossier inexistant…).

## Sans déploiement automatique

Télécharger le dépôt (**Code → Download ZIP**), puis envoyer le contenu du dossier
`yoga/` dans le dossier `/yoga` du site avec un logiciel FTP. Ne jamais écraser
le `config.php` du serveur.
