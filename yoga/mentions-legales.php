<?php
require __DIR__ . '/inc/bootstrap.php';
$titre = 'Mentions légales – ' . $D['association'];
$description = 'Mentions légales du site de l\'association ' . $D['association'] . '.';
require __DIR__ . '/inc/header.php';
?>
<section class="section"><div class="wrap prose">
  <h1>Mentions légales</h1>

  <h2>Éditeur du site</h2>
  <ul class="list">
    <li>Éditeur : association <?= e($D['denomination']) ?></li>
    <li>Forme juridique : <?= val($D['forme_juridique'], 'ex. association déclarée (loi du 1er juillet 1901)') ?></li>
    <li>Siège social : <?= val($D['siege_social']) ?></li>
    <li>Numéro RNA : <?= val($D['rna'], 'W suivi de 9 chiffres') ?></li>
    <li>Déclaration : <?= e($D['declaration']) ?></li>
    <li>SIRET : <?= val($D['siret'], '14 chiffres, ou « Non attribué »') ?></li>
    <li>Numéro de TVA intracommunautaire : <?= val($D['tva'], 'numéro, ou « Non applicable »') ?></li>
    <li>E-mail : <a href="mailto:<?= e($D['email']) ?>"><?= e($D['email']) ?></a></li>
    <li>Téléphone : <?php if ($D['telephone']): ?><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $D['telephone'])) ?>"><?= e($D['telephone']) ?></a><?php else: ?><?= val(null, 'obligatoire pour une association') ?><?php endif; ?></li>
    <li>Directeur de la publication : <?= val($D['directeur_publication']) ?></li>
  </ul>

  <h2>Hébergement</h2>
  <ul class="list">
    <li>Hébergeur : <?= val($D['hebergeur_nom']) ?></li>
    <li>Adresse : <?= val($D['hebergeur_adresse']) ?></li>
    <li>Téléphone : <?= val($D['hebergeur_telephone']) ?></li>
  </ul>

  <h2>Crédits photos</h2>
  <ul class="list">
    <li>Photos de l'accueil (stupa), de la posture, de la section « À propos » (abri rocheux), des sangles et des élastiques : © <?= e($D['nom']) ?>, tous droits réservés</li>
    <li>Briques : « <a href="https://commons.wikimedia.org/wiki/File:Cork_yoga_blocks.jpg" target="_blank" rel="noopener">Cork yoga blocks</a> », Ian Alexander, licence <a href="https://creativecommons.org/licenses/by-sa/4.0/deed.fr" target="_blank" rel="noopener">CC BY-SA 4.0</a>, via Wikimedia Commons, recadrée et redimensionnée. Ce recadrage est diffusé sous la même licence.</li>
    <li>Balles : « <a href="https://commons.wikimedia.org/wiki/File:Massage_balls.jpg" target="_blank" rel="noopener">Massage balls</a> », Corn cheese, domaine public (<a href="https://creativecommons.org/publicdomain/zero/1.0/deed.fr" target="_blank" rel="noopener">CC0</a>), via Wikimedia Commons, recadrée et redimensionnée</li>
  </ul>

  <p><a href="index.php">Retour à l'accueil</a></p>
</div></section>
<?php require __DIR__ . '/inc/footer.php'; ?>
