<?php
require __DIR__ . '/inc/bootstrap.php';

$titre = 'Boris Chevalier, cours de yoga à ' . $D['ville'];
$description = 'Cours de yoga tous niveaux et remplacements. Rigueur posturale et écoute du souffle. Une attention particulière aux sportifs.';

// Retour du formulaire de contact (message de confirmation ou erreurs)
start_session();
$flash = $_SESSION['contact_flash'] ?? null;
unset($_SESSION['contact_flash']);
$ancien = $flash['ancien'] ?? ['nom' => '', 'email' => '', 'message' => ''];
$erreurs = $flash['erreurs'] ?? [];

require __DIR__ . '/inc/header.php';
?>

<section id="accueil" class="hero">
  <div class="wrap hero-inner">
    <h1>Yoga, la rigueur de la posture et l'écoute du souffle</h1>
    <p class="hero-sub">Découvrir et vivre une expérience à travers la pratique d'un cours de yoga</p>
    <p><a class="btn" href="#contact">Prendre contact</a></p>
  </div>
</section>

<section id="apports" class="section section-alt section-apports">
  <div class="wrap">
    <h2>Ce que la pratique peut vous apporter</h2>
    <ul class="apports">
      <li>
        <h3>Une posture plus juste</h3>
        <p>Des appuis stables, des alignements respectés, un tonus ajusté : ni relâché, ni crispé.</p>
      </li>
      <li>
        <h3>Un souffle vécu</h3>
        <p>La posture est placée pour que le souffle circule et puisse être pleinement ressenti.</p>
      </li>
      <li>
        <h3>Mobilité et attention aux sensations</h3>
        <p>Un corps qui bouge avec plus de liberté, et une écoute plus fine de ce qu'il exprime.</p>
      </li>
      <li>
        <h3>Se connecter, se reconnecter</h3>
        <p>Le corps, le souffle et le mental se retrouvent. Un retour à soi, à l'écart du rythme du quotidien.</p>
      </li>
      <li>
        <h3>Être présent</h3>
        <p>Une attention tournée vers l'instant, vers ce qui se joue en silence dans le corps.</p>
      </li>
      <li>
        <h3>Se rendre disponible</h3>
        <p>Sans chercher de résultat, se mettre en disposition d'écoute et laisser apparaître ce qui se présente.</p>
      </li>
    </ul>
  </div>
</section>

<section id="approche" class="section">
  <div class="wrap">
    <h2>Approche</h2>
    <div class="approche-grid">
    <figure class="approche-photo">
      <img src="images/posture.jpg" srcset="images/posture-600.jpg 600w, images/posture.jpg 900w" sizes="(min-width: 860px) 360px, 100vw" width="900" height="1200" loading="lazy" alt="Statue ailée d'un temple, bras levés, soutenant l'avancée du toit, solidement ancrée sur ses appuis">
    </figure>
    <ul class="cards cards-stack">
      <li class="card">
        <h3>Précision incarnée</h3>
        <p>Le corps s'éveille par une pédagogie précise, dans la transmission de Nil Hahoutoff.</p>
      </li>
      <li class="card">
        <h3>Souffle et écoute</h3>
        <p>L'attention se tourne vers la circulation du souffle, dans la transmission du Yoga de l'Énergie.</p>
      </li>
      <li class="card">
        <h3>Respect de votre physiologie</h3>
        <p>La pratique s'adapte à votre corps plutôt qu'à un idéal de posture.</p>
      </li>
    </ul>
    </div>
  </div>
</section>

<section id="a-propos" class="section section-alt">
  <div class="wrap">
    <h2>À propos</h2>
    <div class="apropos-grid">
    <figure class="apropos-photo">
      <img src="images/a-propos.jpg" srcset="images/a-propos-640.jpg 640w, images/a-propos.jpg 1000w" sizes="(min-width: 960px) 420px, 100vw" width="1000" height="750" loading="lazy" alt="Peintures du Bouddha méditant sur la paroi d'un abri rocheux, avec de petites statues dorées">
    </figure>
    <div class="prose">
    <p>Ingénieur de formation, je porte depuis l'enfance un besoin profond de canaliser mon énergie par le mouvement. Le sport a longtemps été ce chemin — course à pied, endurance, jusqu'à un Ironman. Mais c'est en découvrant le yoga, autour de la trentaine, que j'ai trouvé un espace où le corps, le souffle et le mental cessent d'être séparés.</p>
    <p>Ma pratique sportive de longue date m'a donné une connaissance intime de l'anatomie et du corps en mouvement — comment il se fatigue, se répare, s'adapte à ses limites et les dépasse. Cette expérience concrète du corps sous l'effort m'aide aujourd'hui à guider chaque pratiquant avec justesse, en respectant sa physiologie propre plutôt qu'un idéal de posture.</p>
    <p>Ma pratique de coach en entreprise et ma formation en préparation mentale m'ont appris une chose essentielle : accompagner, c'est d'abord être présent — à l'autre, à ce qui se joue en silence dans un corps qui cherche son équilibre. C'est cette présence que je souhaite mettre au service de mon enseignement du yoga.</p>

    <h3 id="formation">Formation</h3>
    <ul class="list">
      <li>École Française de Yoga : quatre années, plus de 1000 heures</li>
      <li>Transmission de Nil Hahoutoff, reçue auprès de Patrick Tomatis</li>
      <li>Yoga de l'Énergie, reçu auprès de Gianna Dupont</li>
      <li>Formation en préparation mentale<?= $D['organisme_prepa_mentale'] !== null ? ' (' . e($D['organisme_prepa_mentale']) . ')' : ' ' . val(null, 'organisme et année, si vous souhaitez les afficher') ?></li>
    </ul>
    </div>
    </div>
  </div>
</section>

<section id="cours" class="section">
  <div class="wrap">
    <h2>Cours</h2>
    <ul class="cards">
      <li class="card">
        <h3>Les cours du vendredi (4 places)</h3>
        <p>En fin de journée, chez moi, en petit groupe.</p>
        <p class="card-meta">Places : <?= val($D['places'], 'confirmer « petit groupe » et le nombre de places') ?></p>
      </li>
      <li class="card">
        <h3>Remplacements</h3>
        <p>Pour les studios et les associations : des cours dispensés en groupe, avec une attention particulière portée à votre pratique, pour vous assurer que vous faites bien, sans en faire trop, et laisser le souffle se développer.</p>
      </li>
      <li class="card">
        <h3>Yoga pour les sportifs</h3>
        <p>Pour les coureurs et pratiquants d'endurance : travailler la mobilité, la respiration et l'attention aux sensations, en complément de l'entraînement.</p>
      </li>
    </ul>
  </div>
</section>

<section id="materiel" class="section section-alt">
  <div class="wrap">
    <h2>Le matériel utilisé</h2>
    <ul class="cards cards-mat">
      <li class="card">
        <h3>Le tapis</h3>
        <p>Une surface antidérapante pour des appuis stables, base de chaque posture.</p>
        <p class="card-link"><a href="https://chin-mudra.yoga/" target="_blank" rel="noopener">Tapis Chin Mudra<span class="visually-hidden"> (nouvelle fenêtre)</span> ↗</a></p>
      </li>
      <li class="card card-img">
        <img src="images/materiel-sangle.jpg" width="640" height="480" loading="lazy" alt="Jambes tendues maintenues par deux sangles de yoga, une brique entre les cuisses">
        <h3>La sangle</h3>
        <p>Elle prolonge les bras et aide à garder l'alignement quand le corps n'atteint pas encore la forme complète de la posture.</p>
      </li>
      <li class="card card-img">
        <img src="images/materiel-briques.jpg" width="640" height="480" loading="lazy" alt="Brique de yoga en liège posée sur un parquet">
        <h3>Les briques</h3>
        <p>Elles rapprochent le sol, soutiennent le corps et permettent d'ajuster la posture à chacun.</p>
      </li>
      <li class="card card-img">
        <img src="images/materiel-elastique.jpg" width="640" height="480" loading="lazy" alt="Femme tendant un élastique de résistance entre ses deux mains">
        <h3>Les élastiques</h3>
        <p>Ils offrent une résistance douce pour éveiller le tonus et sentir la direction d'un mouvement.</p>
      </li>
      <li class="card card-img">
        <img src="images/materiel-balles.jpg" width="640" height="480" loading="lazy" alt="Deux balles bleues, l'une à picots, l'autre lisse">
        <h3>Les balles</h3>
        <p>Placées sous les pieds ou contre le corps, elles éveillent les sensations et affinent l'écoute.</p>
      </li>
    </ul>
  </div>
</section>

<section id="infos" class="section">
  <div class="wrap">
    <h2>Infos pratiques</h2>
    <dl class="infos">
      <div><dt>Lieu</dt><dd><?= e($D['ville']) ?> (l'adresse exacte est communiquée après contact)</dd></div>
      <div><dt>Horaire du vendredi</dt><dd><?= val($D['horaire_vendredi']) ?></dd></div>
      <div><dt>Durée d'une séance</dt><dd><?= val($D['duree_seance']) ?></dd></div>
      <div><dt>Tarifs</dt><dd><?= val($D['tarifs']) ?></dd></div>
      <div><dt>Zone d'intervention pour les remplacements</dt><dd><?= val($D['zone_remplacements']) ?></dd></div>
    </dl>
  </div>
</section>

<section id="faq" class="section section-alt">
  <div class="wrap prose">
    <h2>Questions fréquentes</h2>
    <details>
      <summary>Faut-il être souple ou avoir déjà pratiqué ?</summary>
      <p>Non. Chacun pratique avec sa condition du moment. Le yoga vise à relâcher ce qui est tendu et à tonifier ce qui est faible, pour chercher un équilibre.</p>
    </details>
    <details>
      <summary>Que faut-il apporter ?</summary>
      <p>Simplement une tenue confortable. Vous pouvez apporter votre tapis. Les sangles, balles, briques et élastiques sont apportés par l'enseignant.</p>
    </details>
    <details>
      <summary>J'ai une blessure ou un problème de santé.</summary>
      <p>En cas de blessure ou d'opération (par exemple la pose d'une prothèse), informez l'enseignant avant la séance. De même si vous traversez des périodes de migraines. En cas de doute, demandez aussi l'avis de votre médecin.</p>
    </details>
    <details>
      <summary>Peut-on essayer une séance ?</summary>
      <p>Oui, il est tout à fait possible d'organiser une séance d'essai pour vous faire une idée plus précise. C'est d'ailleurs toujours ainsi que cela commence.</p>
    </details>
  </div>
</section>

<section id="contact" class="section section-contact">
  <div class="wrap contact-grid">
    <div>
      <h2>Contact</h2>
      <p class="lead">Une question, une séance d'essai, un remplacement ? Écrivez-moi.</p>
      <ul class="contact-list">
        <li>E-mail : <a href="mailto:<?= e($D['email']) ?>"><?= e($D['email']) ?></a></li>
        <li>Téléphone : <?php if ($D['telephone']): ?><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $D['telephone'])) ?>"><?= e($D['telephone']) ?></a><?php else: ?><?= val(null) ?><?php endif; ?></li>
      </ul>
    </div>

    <form class="form" action="contact.php" method="post" novalidate>
      <?php if ($flash && !empty($flash['ok'])): ?>
        <p class="alert alert-ok" role="status" tabindex="-1" id="form-retour">Merci, votre message a bien été envoyé. Je vous réponds rapidement.</p>
      <?php elseif ($erreurs): ?>
        <div class="alert alert-err" role="alert" tabindex="-1" id="form-retour">
          <p>Le message n'a pas pu être envoyé :</p>
          <ul><?php foreach ($erreurs as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
        </div>
      <?php endif; ?>

      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="t" value="<?= time() ?>">

      <div class="field">
        <label for="nom">Nom</label>
        <input id="nom" name="nom" type="text" autocomplete="name" required maxlength="100" value="<?= e($ancien['nom']) ?>">
      </div>
      <div class="field">
        <label for="email">E-mail</label>
        <input id="email" name="email" type="email" autocomplete="email" required maxlength="190" value="<?= e($ancien['email']) ?>">
      </div>
      <div class="field">
        <label for="message">Message</label>
        <textarea id="message" name="message" rows="6" required maxlength="5000"><?= e($ancien['message']) ?></textarea>
      </div>
      <!-- Champ piège anti-robots : invisible pour les visiteurs -->
      <div class="hp" aria-hidden="true">
        <label for="site_web">Ne pas remplir ce champ</label>
        <input id="site_web" name="site_web" type="text" tabindex="-1" autocomplete="off">
      </div>
      <p class="form-note">Vos informations servent uniquement à vous répondre. <a href="confidentialite.php">En savoir plus</a>.</p>
      <button class="btn" type="submit">Envoyer</button>
    </form>
  </div>
</section>

<?php require __DIR__ . '/inc/footer.php'; ?>
