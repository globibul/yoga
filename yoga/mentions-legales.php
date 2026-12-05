<?php
require __DIR__ . '/inc/bootstrap.php';
$titre = 'Mentions légales – ' . $D['nom'];
$description = 'Mentions légales du site de ' . $D['nom'] . ', enseignant de yoga.';
require __DIR__ . '/inc/header.php';
?>
<section class="section"><div class="wrap prose">
  <h1>Mentions légales</h1>

  <h2>Éditeur du site</h2>
  <ul class="list">
    <li>Éditeur : <?= e($D['nom']) ?></li>
    <li>Statut juridique : <?= val($D['statut_juridique'], 'ex. entrepreneur individuel (EI), à confirmer') ?></li>
    <li>SIRET : <?= val($D['siret'], 'numéro à 14 chiffres') ?></li>
    <li>Numéro d'immatriculation (RNE ou RCS selon l'activité) : <?= val($D['immatriculation']) ?></li>
    <li>Adresse de domiciliation : <?= val($D['adresse_domiciliation']) ?></li>
    <li>E-mail : <a href="mailto:<?= e($D['email']) ?>"><?= e($D['email']) ?></a></li>
    <li>Téléphone : <?= val($D['telephone']) ?></li>
    <li>TVA intracommunautaire : <?= val($D['tva'], 'si applicable') ?></li>
    <li>Directeur de la publication : <?= e($D['nom']) ?></li>
  </ul>

  <h2>Hébergement</h2>
  <p><?= val($D['hebergeur'], 'nom, adresse et téléphone de l\'hébergeur') ?></p>

  <h2>Conditions générales de vente</h2>
  <p><?= val($D['cgv'], 'obligatoires si le site s\'adresse en tant que vendeur à des particuliers') ?></p>

  <p><a href="index.php">Retour à l'accueil</a></p>
</div></section>
<?php require __DIR__ . '/inc/footer.php'; ?>
