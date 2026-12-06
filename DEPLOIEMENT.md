# Déploiement du site yoga (Gandi, SFTP)

Le site est dans le dossier `yoga/`. Le fichier `.github/workflows/deploy.yml`
l'envoie automatiquement sur l'hébergeur, **par SFTP**, à chaque push sur `main`
qui modifie `yoga/`. On peut aussi le lancer à la main : onglet **Actions** →
« Déployer le site yoga » → **Run workflow**.

L'envoi utilise l'outil `lftp`, installé à chaque lancement sur la machine de GitHub.

Tant que les 4 secrets ci-dessous ne sont pas renseignés, le déploiement **échoue
(en rouge)** et n'envoie rien. L'étape « Diagnostic des réglages FTP » indique
quels secrets sont trouvés (`true`) ou absents (`false`), sans afficher leurs valeurs.

## 1. Réglages à faire une fois dans GitHub

Dans le dépôt : **Settings → Secrets and variables → Actions**.

### Onglet « Secrets » → section « Repository secrets »

Les noms commencent par `FTP_` pour des raisons historiques ; ils servent bien au SFTP.

| Nom | Valeur | Où la trouver |
|---|---|---|
| `FTP_SERVER` | Adresse du serveur **SFTP**, sans `sftp://` | Celle que vous utilisez dans FileZilla, ou le panneau Gandi de l'hébergement |
| `FTP_USERNAME` | Identifiant SFTP | Idem |
| `FTP_PASSWORD` | Mot de passe SFTP | Idem |
| `FTP_SERVER_DIR` | Dossier de destination sur le serveur, **terminé par `/`** | Le dossier où vous déposez habituellement le site, suivi de `yoga/` |

Ne mettez jamais ces valeurs dans un fichier du dépôt, ni dans une conversation.

### Facultatif mais recommandé : `SFTP_KNOWN_HOSTS` (secret)

Sans lui, le déploiement accepte la clé que présente le serveur sans la vérifier
(un avertissement l'indique). Pour la vérifier, depuis un ordinateur qui a OpenSSH :

```bash
ssh-keyscan -p 22 ADRESSE_DU_SERVEUR_SFTP
```

Collez tout le résultat dans un secret nommé `SFTP_KNOWN_HOSTS`. Comparez si possible
l'empreinte avec celle affichée par FileZilla ou Gandi.

### Onglet « Variables » (facultatif)

| Nom | Valeur par défaut | Quand la changer |
|---|---|---|
| `FTP_PORT` | `22` | Si Gandi indique un autre port SFTP |

## 2. Préparer le serveur (une seule fois)

Le déploiement envoie les fichiers, mais ne touche ni à la base de données ni à `config.php`.

Sans base ni `config.php`, le formulaire envoie quand même chaque message par e-mail (fonction `mail()` de PHP) à l'adresse `email_formulaire` de `inc/donnees.php`. Il n'affiche une erreur que si l'enregistrement ET l'e-mail échouent.

1. Créer une base MySQL dans le panneau de l'hébergeur.
2. Dans phpMyAdmin, exécuter le contenu de `yoga/sql/schema.sql`.
3. Sur le serveur, dans le dossier du site, copier `config.example.php` sous le nom `config.php` et le remplir.
4. Ouvrir `…/yoga/admin.php` pour créer le mot de passe admin, et coller la ligne obtenue dans `config.php`.

## 3. Ce que le déploiement envoie

- **Envoyé :** le contenu de `yoga/`, seulement les fichiers nouveaux ou modifiés.
- **Jamais envoyé :** `config.php`, `README.md`, le dossier `sql/`.
- **Rien n'est supprimé sur le serveur.** Un fichier retiré du dépôt reste en ligne :
  supprimez-le à la main (FileZilla) si besoin.

## 4. Vérifier un déploiement

Onglet **Actions** du dépôt : chaque déploiement y apparaît, en vert s'il a réussi,
en rouge sinon. Cliquez dessus pour lire le détail. Quelques pistes (le texte exact des messages peut varier) :

| Message | Cause probable |
|---|---|
| `Connection refused` / `connexion refusée` | Mauvaise adresse ou mauvais port |
| `Login failed` / `Permission denied` | Identifiant ou mot de passe incorrect |
| `Host key verification failed` | `SFTP_KNOWN_HOSTS` ne correspond pas au serveur |
| `Access failed` ou `No such file` | `FTP_SERVER_DIR` ne correspond pas au bon dossier |

## Sans déploiement automatique

Télécharger le dépôt (**Code → Download ZIP**), puis envoyer le contenu du dossier
`yoga/` dans le dossier `/yoga` du site avec FileZilla (SFTP). Ne jamais écraser
le `config.php` du serveur.
