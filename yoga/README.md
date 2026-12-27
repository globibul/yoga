# Site yoga – Boris Chevalier

Version : **V37.2026.12.27.18.36**
Adresse prévue : `omiplace…/yoga` (dossier `yoga` du site omiplace ; extension du domaine à préciser).
Source des textes : document « Yoga – Contenus du site web » (V2.2026.12.05.09.28).

## Contenu du dossier

| Fichier | Rôle |
|---|---|
| `index.php` | Page principale (Accueil, Mon approche, À propos, Formation, Cours, Infos pratiques, Questions fréquentes, Contact) |
| `mentions-legales.php`, `confidentialite.php` | Pages liées en pied de page |
| `contact.php` | Traite le formulaire : vérifications, enregistrement dans MySQL, e-mail facultatif |
| `admin.php` | Page privée, protégée par mot de passe, pour lire les messages reçus |
| `inc/donnees.php` | **Toutes les informations à compléter** (horaires, tarifs, SIRET…) |
| `inc/bootstrap.php` | Fonctions communes et **numéro de version** |
| `inc/header.php`, `inc/footer.php` | En-tête et pied de page communs |
| `config.example.php` | Modèle de configuration (MySQL, e-mail, mot de passe admin) |
| `sql/schema.sql` | Création de la table `messages` |
| `css/style.css` | Mise en forme (couleurs du logo Omi) |
| `fonts/` | Police Quicksand, hébergée sur le site (licence SIL OFL) |
| `images/` | Logos Omi, icône d'onglet, photo du bandeau d'accueil (`fond-accueil.jpg` et sa version téléphone `fond-accueil-1000.jpg`) |

## Modifier le site

- **Informations manquantes** : ouvrez `inc/donnees.php` et remplacez chaque `null` par la valeur entre guillemets. Tant qu'une valeur manque, le site affiche « [À COMPLÉTER] » surligné en jaune. Aucun ne doit rester en ligne.
- **Textes** : ils sont directement dans `index.php`, lisibles entre les balises.
- **Couleurs** : en haut de `css/style.css` (variables `--bleu`, `--dore`…).
- **Nouvelle version** : changez `SITE_VERSION` dans `inc/bootstrap.php` (format VX.Année.mois.jour.heure.minute), la version en haut de ce README, et ajoutez une ligne à l'historique.

## Aperçu sur votre ordinateur

PHP doit être installé. Depuis le dossier **parent** de `yoga` :

```bash
php -S localhost:8000
```

Puis ouvrez http://localhost:8000/yoga/. Le formulaire a besoin de MySQL (voir ci-dessous) ; le reste s'affiche sans.

## Mise en ligne

**Déploiement automatique :** à chaque push sur `main`, GitHub envoie ce dossier sur l'hébergeur (Gandi) par SFTP. Réglages dans [DEPLOIEMENT.md](../DEPLOIEMENT.md). Les étapes 2 à 6 ci-dessous restent à faire une fois sur le serveur.

1. **Envoyer les fichiers** dans un dossier `yoga` du site (FTP ou gestionnaire de fichiers de l'hébergeur).
2. **Créer une base MySQL** dans le panneau de l'hébergeur. Notez l'hôte, le nom de la base, l'utilisateur et le mot de passe.
3. **Créer la table** : dans phpMyAdmin, sélectionnez la base, onglet « SQL », collez le contenu de `sql/schema.sql`, exécutez.
4. **Configurer** : copiez `config.example.php` sous le nom `config.php` et remplissez les identifiants. Ne partagez jamais `config.php`.
5. **Mot de passe admin** : ouvrez `…/yoga/admin.php`, choisissez un mot de passe, et collez la ligne obtenue dans `config.php`.
6. **Tester** : envoyez un message avec le formulaire, puis lisez-le sur `admin.php`.
7. **E-mail de notification (facultatif)** : indiquez une adresse dans `notification_email` de `config.php`. L'envoi utilise la fonction `mail()` de PHP ; selon l'hébergeur, elle peut être désactivée ou les e-mails peuvent arriver dans les indésirables. À tester.
8. **Relire** sur téléphone et ordinateur : plus aucun « [À COMPLÉTER] ».

### Sécurité

- Les dossiers `inc/` et `sql/` contiennent un fichier `.htaccess` qui en interdit l'accès direct. Il ne fonctionne qu'avec un serveur Apache ; demandez à l'hébergeur si c'est le cas.
- Utilisez le site en **https** pour protéger le mot de passe de `admin.php`.
- Le formulaire est protégé par un jeton de sécurité, un champ piège anti-robots et un délai minimal de 3 secondes. Les requêtes SQL sont préparées.

## Technique

- PHP avec l'extension PDO MySQL. Testé avec PHP 8.3 et MariaDB ; je pense qu'il fonctionne dès PHP 7.4, sans l'avoir vérifié.
- Aucun traceur, aucun service externe. Un seul cookie technique (`omi_session`) pour le formulaire et la page admin.

## Historique

| Version | Changements |
|---|---|
| V37.2026.12.27.18.36 | Accueil : « Cours de Yoga à Malakoff, Vanves, Montrouge, Paris » |
| V36.2026.12.27.17.46 | Accueil : « Cours de yoga à Montrouge et Paris » |
| V35.2026.12.26.17.32 | FAQ « Que faut-il apporter ? » : balles retirées de la liste du matériel |
| V34.2026.12.26.17.31 | Matériel : carte « Les balles » supprimée |
| V33.2026.12.13.15.30 | Fichier de validation Google Search Console (google7c14d1f2ad182b71.html) |
| V32.2026.12.13.15.24 | Remplacements retirés partout (carte Cours, description Google, Contact, infos pratiques) ; emplacement prévu pour la balise de validation Google Search Console |
| V31.2026.12.13.15.22 | Référencement local : Malakoff, Vanves, Châtillon, Montrouge dans le titre, la description, l'accueil et les infos pratiques ; balises Open Graph et données structurées (schema.org) |
| V30.2026.12.09.20.35 | Matériel : photo des balles retirée, remplacée par « Photo à venir » ; crédit correspondant retiré |
| V29.2026.12.06.18.12 | Formulaire : messages envoyés à l'adresse Gmail, objet « Demande cours de yoga – nom » ; confidentialité mise à jour (Gmail) |
| V28.2026.12.06.18.10 | Formulaire : chaque message est envoyé par e-mail à l'adresse de contact, même sans base de données ; erreur seulement si l'enregistrement et l'e-mail échouent |
| V27.2026.12.06.15.05 | Nouvelle adresse e-mail de contact (club.fr) ; confidentialité adaptée (messagerie, transferts) |
| V26.2026.12.06.15.02 | Téléphone de l'association dans les mentions légales ; plus aucun [À COMPLÉTER]. Version figée : tag Git V1.1 |
| V25.2026.12.06.14.58 | Infos pratiques (horaire du vendredi, durée, tarifs) ; zone de remplacements masquée tant qu'elle est vide ; confidentialité complétée (base légale, prestataires, conservation, transferts) |
| V24.2026.12.06.14.50 | Mentions légales : SIRET « Non attribué » |
| V23.2026.12.06.14.45 | Nom « OMI » partout (titre, en-tête, pied de page, mentions légales) ; ligne téléphone remise dans les mentions légales (obligatoire pour une personne morale, LCEN art. 1-1) |
| V22.2026.12.06.14.14 | Mentions légales : association OMI (RNA, siège, déclaration), TVA non applicable, pas de téléphone, hébergeur Gandi SAS complété (source gandi.net) |
| V21.2026.12.06.13.20 | Site édité par l'association Omiplace : titre, en-tête et pied de page ; mentions légales d'association (forme juridique, siège, RNA, SIRET, TVA, directeur de la publication) ; confidentialité ; crédits photos mis à jour |
| V20.2026.12.06.02.16 | Matériel : photos personnelles pour les sangles et les élastiques ; crédits photos mis à jour |
| V19.2026.12.06.00.31 | Mentions légales conformes à la fiche F37351 de service-public (EI, domiciliation, téléphone, RNE, TVA, directeur de la publication, hébergeur) ; lien vers les coordonnées dans Contact ; confidentialité complétée (champs obligatoires, droits, CNIL) |
| V18.2026.12.06.00.12 | Contact : lignes E-mail et Téléphone retirées (formulaire seul) ; message d'erreur du formulaire adapté |
| V17.2026.12.05.23.59 | « À propos » : plus de [À COMPLÉTER] après « Formation en préparation mentale » |
| V16.2026.12.05.23.53 | Photo de l'abri rocheux aux peintures du Bouddha dans « À propos » |
| V15.2026.12.05.23.51 | Cours : « Les cours du vendredi (4 places) » ; « Remplacements » pour les studios et associations (cours en groupe, attention à la pratique, laisser le souffle se développer) |
| V14.2026.12.05.23.47 | Présentation : « trouve ses limites » devient « s'adapte à ses limites » |
| V13.2026.12.05.23.24 | Numéro de version unique : deux commits V12 avaient été faits en parallèle par deux sessions ; contenu inchangé |
| V12.2026.12.05.23.23 | « Mon approche » devient « Approche » ; photos libres de droits (Wikimedia Commons) pour sangle, briques, élastiques, balles ; crédits photos dans les mentions légales |
| V12.2026.12.05.23.18 | Questions fréquentes : chacun pratique avec sa condition (relâcher ce qui est tendu, tonifier ce qui est faible) ; tenue confortable, tapis possible, petit matériel apporté par l'enseignant ; prévenir en cas de blessure, d'opération (prothèse) ou de migraines ; séance d'essai possible |
| V11.2026.12.05.22.57 | Photo de la statue ailée dans « Mon approche » (à gauche des cartes sur ordinateur, au-dessus sur téléphone) |
| V10.2026.12.05.20.02 | Mode lecture : sélection du texte désactivée et curseur normal sur le texte (sauf formulaire, adresses e-mail et page admin) |
| V9.2026.12.05.16.22 | « Le matériel utilisé » devient une section à part (lien « Matériel » dans le menu) ; lien vers les tapis Chin Mudra (chin-mudra.yoga) |
| V8.2026.12.05.16.06 | Partie « Le matériel utilisé » dans la section Cours : tapis, sangle, briques, élastiques, balles |
| V7.2026.12.05.16.03 | Mentions légales : retrait du numéro d'immatriculation (RNE/RCS), de l'adresse de domiciliation, de la TVA intracommunautaire, du directeur de la publication et des conditions générales de vente |
| V6.2026.12.05.16.01 | Nouvelle section « Ce que la pratique peut vous apporter » sous l'accueil (6 apports), lien « Apports » dans le menu |
| V5.2026.12.05.15.59 | Bouton de l'accueil : « Me contacter » devient « Prendre contact » |
| V4.2026.12.05.15.59 | Retrait du nom « Boris Chevalier » au-dessus du titre de l'accueil (il reste dans l'en-tête) |
| V3.2026.12.05.15.57 | Nouveau sous-titre d'accueil : « Découvrir et vivre une expérience à travers la pratique d'un cours de yoga » |
| V2.2026.12.05.15.46 | Photo en fond du bandeau d'accueil (voile bleu, texte blanc, bouton doré) ; déploiement SFTP vers Gandi |
| V1.2026.12.05.09.39 | Première version : page unique, formulaire enregistré dans MySQL, page admin, mentions légales et confidentialité, logo Omi |
