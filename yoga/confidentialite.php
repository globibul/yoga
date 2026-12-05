<?php
require __DIR__ . '/inc/bootstrap.php';
$titre = 'Confidentialité – ' . $D['nom'];
$description = 'Politique de confidentialité du site de ' . $D['nom'] . '.';
require __DIR__ . '/inc/header.php';
?>
<section class="section"><div class="wrap prose">
  <h1>Confidentialité</h1>

  <h2>Formulaire de contact</h2>
  <p>Responsable du traitement : <?= e($D['nom']) ?>. Les informations envoyées (nom, e-mail, message) servent uniquement à répondre à la demande.</p>
  <ul class="list">
    <li>Base légale : <?= val($D['base_legale']) ?></li>
    <li>Destinataires : <?= e($D['nom']) ?> et les prestataires techniques (<?= val($D['prestataires']) ?>)</li>
    <li>Durée de conservation : <?= val($D['conservation']) ?></li>
    <li>Transferts hors Union européenne : <?= val($D['transferts_hors_ue'], 'selon la messagerie et l\'hébergeur') ?></li>
  </ul>
  <p>Vous pouvez demander l'accès, la rectification ou la suppression de vos données à l'adresse <a href="mailto:<?= e($D['email']) ?>"><?= e($D['email']) ?></a>, et saisir la CNIL.</p>

  <h2>Cookies</h2>
  <p>Ce site n'utilise aucun traceur ni cookie publicitaire ou de mesure d'audience. Il dépose un seul cookie technique (« omi_session »), qui sert à sécuriser le formulaire de contact. Il est supprimé à la fermeture du navigateur.</p>
  <p>Les polices de caractères sont hébergées sur ce site : aucune donnée n'est envoyée à un service tiers lors de la visite.</p>

  <p><a href="index.php">Retour à l'accueil</a></p>
</div></section>
<?php require __DIR__ . '/inc/footer.php'; ?>
