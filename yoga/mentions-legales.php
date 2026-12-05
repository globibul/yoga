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
    <li>E-mail : <a href="mailto:<?= e($D['email']) ?>"><?= e($D['email']) ?></a></li>
    <li>Téléphone : <?= val($D['telephone']) ?></li>
  </ul>

  <h2>Hébergement</h2>
  <p><?= val($D['hebergeur'], 'nom, adresse et téléphone de l\'hébergeur') ?></p>

  <p><a href="index.php">Retour à l'accueil</a></p>
</div></section>
<?php require __DIR__ . '/inc/footer.php'; ?>
