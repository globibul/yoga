<?php
/** @var array $D  @var string $titre  @var string $description */
$accueil = page_courante() === 'index.php' ? '' : 'index.php';
?><!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($titre) ?></title>
<meta name="description" content="<?= e($description) ?>">
<?php if (!empty($noindex)): ?><meta name="robots" content="noindex, nofollow">
<?php endif; ?>
<?php if (!empty($D['google_verification'])): ?><meta name="google-site-verification" content="<?= e($D['google_verification']) ?>">
<?php endif; ?>
<meta property="og:type" content="website">
<meta property="og:locale" content="fr_FR">
<meta property="og:site_name" content="<?= e($D['association']) ?>">
<meta property="og:title" content="<?= e($titre) ?>">
<meta property="og:description" content="<?= e($description) ?>">
<meta property="og:image" content="<?= e(url_site()) ?>images/fond-accueil-1000.jpg">
<?php if (!empty($accueil_seo)): ?>
<script type="application/ld+json"><?= json_encode([
    '@context'    => 'https://schema.org',
    '@type'       => 'SportsOrganization',
    'name'        => $D['association'],
    'sport'       => 'Yoga',
    'description' => $description,
    'email'       => $D['email'],
    'telephone'   => $D['telephone'],
    'areaServed'  => array_map(fn($c) => ['@type' => 'City', 'name' => $c], $D['communes']),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
<?php endif; ?>
<link rel="icon" href="images/favicon.svg" type="image/svg+xml">
<link rel="preload" href="fonts/quicksand-latin-600-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="css/style.css?v=<?= e(SITE_VERSION) ?>">
</head>
<body>
<a class="skip" href="#contenu">Aller au contenu</a>
<header class="site-header">
  <div class="wrap header-inner">
    <a class="brand" href="<?= $accueil ?: '#accueil' ?>">
      <span class="brand-logo"><?php readfile(__DIR__ . '/../images/logo-omi-light.svg'); ?></span>
      <span class="brand-name"><?= e($D['association']) ?></span>
    </a>
    <nav aria-label="Navigation principale">
      <ul>
        <li><a href="<?= $accueil ?>#apports">Apports</a></li>
        <li><a href="<?= $accueil ?>#approche">Approche</a></li>
        <li><a href="<?= $accueil ?>#a-propos">À propos</a></li>
        <li><a href="<?= $accueil ?>#cours">Cours</a></li>
        <li><a href="<?= $accueil ?>#materiel">Matériel</a></li>
        <li><a href="<?= $accueil ?>#infos">Infos</a></li>
        <li><a href="<?= $accueil ?>#faq">Questions</a></li>
        <li><a class="nav-cta" href="<?= $accueil ?>#contact">Contact</a></li>
      </ul>
    </nav>
  </div>
</header>
<main id="contenu">
