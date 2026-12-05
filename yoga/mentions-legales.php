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
    <li>Éditeur : <?= e($D['nom']) ?><?= $D['statut_juridique'] !== null ? ', ' . e($D['statut_juridique']) : ' ' . val(null, 'statut, ex. entrepreneur individuel (EI)') ?></li>
    <li>Adresse de domiciliation : <?= val($D['adresse_domiciliation']) ?></li>
    <li>E-mail : <a href="mailto:<?= e($D['email']) ?>"><?= e($D['email']) ?></a></li>
    <li>Téléphone : <?php if ($D['telephone']): ?><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $D['telephone'])) ?>"><?= e($D['telephone']) ?></a><?php else: ?><?= val(null) ?><?php endif; ?></li>
    <li>SIRET : <?= val($D['siret'], 'numéro à 14 chiffres') ?></li>
    <li>Immatriculation au registre national des entreprises (RNE) : <?= val($D['rne']) ?></li>
    <li>Numéro de TVA intracommunautaire : <?= val($D['tva'], 'numéro, ou « Non applicable »') ?></li>
    <li>Directeur de la publication : <?= val($D['directeur_publication']) ?></li>
  </ul>

  <h2>Hébergement</h2>
  <ul class="list">
    <li>Hébergeur : <?= val($D['hebergeur_nom']) ?></li>
    <li>Adresse : <?= val($D['hebergeur_adresse']) ?></li>
    <li>Téléphone : <?= val($D['hebergeur_telephone']) ?></li>
  </ul>

  <h2>Crédits photos</h2>
  <p>Photos de la section « Le matériel utilisé », issues de Wikimedia Commons, recadrées et redimensionnées :</p>
  <ul class="list">
    <li>Sangles : « <a href="https://commons.wikimedia.org/wiki/File:Legs_constained_Iyengaar_Yoga.jpg" target="_blank" rel="noopener">Legs constained Iyengaar Yoga</a> », Quadell, licence <a href="https://creativecommons.org/licenses/by-sa/3.0/deed.fr" target="_blank" rel="noopener">CC BY-SA 3.0</a></li>
    <li>Briques : « <a href="https://commons.wikimedia.org/wiki/File:Cork_yoga_blocks.jpg" target="_blank" rel="noopener">Cork yoga blocks</a> », Ian Alexander, licence <a href="https://creativecommons.org/licenses/by-sa/4.0/deed.fr" target="_blank" rel="noopener">CC BY-SA 4.0</a></li>
    <li>Élastiques : « <a href="https://commons.wikimedia.org/wiki/File:Woman_exercising_with_resistance_band_in_a_gym_setting.jpg" target="_blank" rel="noopener">Woman exercising with resistance band in a gym setting</a> », Shixart1985, licence <a href="https://creativecommons.org/licenses/by/2.0/deed.fr" target="_blank" rel="noopener">CC BY 2.0</a></li>
    <li>Balles : « <a href="https://commons.wikimedia.org/wiki/File:Massage_balls.jpg" target="_blank" rel="noopener">Massage balls</a> », Corn cheese, domaine public (<a href="https://creativecommons.org/publicdomain/zero/1.0/deed.fr" target="_blank" rel="noopener">CC0</a>)</li>
  </ul>
  <p>Les recadrages des photos sous licence CC BY-SA sont diffusés sous la même licence.</p>

  <p><a href="index.php">Retour à l'accueil</a></p>
</div></section>
<?php require __DIR__ . '/inc/footer.php'; ?>
