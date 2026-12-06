<?php
require __DIR__ . '/inc/bootstrap.php';
$titre = 'Confidentialité – ' . $D['association'];
$description = 'Politique de confidentialité du site de l\'association ' . $D['association'] . '.';
require __DIR__ . '/inc/header.php';
?>
<section class="section"><div class="wrap prose">
  <h1>Confidentialité</h1>

  <h2>Formulaire de contact</h2>
  <p>Responsable du traitement : l'association <?= e($D['denomination']) ?>, représentée par <?= e($D['directeur_publication']) ?> (adresse du siège et coordonnées complètes dans les <a href="mentions-legales.php">mentions légales</a>). Les informations envoyées (nom, e-mail, message) servent uniquement à répondre à la demande.</p>
  <p>Les trois champs sont obligatoires : sans eux, je ne peux pas vous répondre.</p>
  <ul class="list">
    <li>Base légale : <?= val($D['base_legale']) ?></li>
    <li>Destinataires : l'association <?= e($D['denomination']) ?> et les prestataires techniques (<?= val($D['prestataires']) ?>)</li>
    <li>Durée de conservation : <?= val($D['conservation']) ?></li>
    <li>Transferts hors Union européenne : <?= val($D['transferts_hors_ue'], 'selon la messagerie et l\'hébergeur') ?></li>
  </ul>
  <p>Vous pouvez demander l'accès à vos données, leur rectification, leur effacement, la limitation de leur traitement, ou vous opposer à ce traitement, en écrivant à <a href="mailto:<?= e($D['email']) ?>"><?= e($D['email']) ?></a>.</p>
  <p>Si vous estimez que vos données ne sont pas traitées conformément aux règles, vous pouvez adresser une réclamation à la CNIL (<a href="https://www.cnil.fr" target="_blank" rel="noopener">cnil.fr</a>).</p>

  <h2>Cookies</h2>
  <p>Ce site n'utilise aucun traceur ni cookie publicitaire ou de mesure d'audience. Il dépose un seul cookie technique (« omi_session »), qui sert à sécuriser le formulaire de contact. Il est supprimé à la fermeture du navigateur.</p>
  <p>Les polices de caractères sont hébergées sur ce site : aucune donnée n'est envoyée à un service tiers lors de la visite.</p>

  <p><a href="index.php">Retour à l'accueil</a></p>
</div></section>
<?php require __DIR__ . '/inc/footer.php'; ?>
