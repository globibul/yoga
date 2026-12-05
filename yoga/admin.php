<?php
/*
 * Page privée : lecture des messages reçus par le formulaire de contact.
 * Protégée par un mot de passe dont l'empreinte est dans config.php.
 */
require __DIR__ . '/inc/bootstrap.php';
start_session();
header('X-Robots-Tag: noindex, nofollow');

$cfg   = config();
$hash  = $cfg['admin_password_hash'] ?? '';
$titre = 'Messages reçus';
$description = '';
$noindex = true;
$info = '';
$empreinte = '';

// Mode installation : aucune empreinte dans config.php, on aide à en créer une.
if ($hash === '') {
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && csrf_ok($_POST['csrf'] ?? null)) {
        $mdp = (string) ($_POST['nouveau'] ?? '');
        if (mb_strlen($mdp) < 12) {
            $info = 'Choisissez un mot de passe d\'au moins 12 caractères.';
        } else {
            $empreinte = password_hash($mdp, PASSWORD_DEFAULT);
        }
    }
    require __DIR__ . '/inc/header.php'; ?>
<section class="section"><div class="wrap prose">
  <h1>Installation de la page des messages</h1>
  <?php if (!$cfg): ?>
    <p class="alert alert-err">Le fichier <code>config.php</code> n'existe pas encore. Copiez <code>config.example.php</code> sous le nom <code>config.php</code>, puis remplissez-le.</p>
  <?php endif; ?>
  <?php if ($empreinte): ?>
    <p>Copiez la ligne ci-dessous dans <code>config.php</code>, à la place de la ligne <code>'admin_password_hash' =&gt; '',</code> :</p>
    <pre class="code"><?= e("'admin_password_hash' => '" . $empreinte . "',") ?></pre>
    <p>Rechargez ensuite cette page et connectez-vous avec votre mot de passe.</p>
  <?php else: ?>
    <p>Choisissez le mot de passe de cette page. Le site calcule une empreinte, que vous collerez dans <code>config.php</code>. Le mot de passe lui-même n'est enregistré nulle part.</p>
    <?php if ($info): ?><p class="alert alert-err"><?= e($info) ?></p><?php endif; ?>
    <form class="form" method="post">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <div class="field"><label for="nouveau">Mot de passe (12 caractères minimum)</label>
        <input id="nouveau" name="nouveau" type="password" autocomplete="new-password" required minlength="12"></div>
      <button class="btn" type="submit">Calculer l'empreinte</button>
    </form>
  <?php endif; ?>
</div></section>
<?php require __DIR__ . '/inc/footer.php';
    exit;
}

$action = $_POST['action'] ?? '';

// Connexion / déconnexion
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && csrf_ok($_POST['csrf'] ?? null)) {
    if ($action === 'login') {
        // Petit frein contre les essais en série.
        $_SESSION['essais'] = ($_SESSION['essais'] ?? 0) + 1;
        if ($_SESSION['essais'] > 5) {
            sleep(2);
        }
        if (password_verify((string) ($_POST['mdp'] ?? ''), $hash)) {
            session_regenerate_id(true);
            $_SESSION['admin'] = true;
            $_SESSION['essais'] = 0;
        } else {
            $info = 'Mot de passe incorrect.';
        }
    } elseif ($action === 'logout') {
        $_SESSION = [];
        session_destroy();
        header('Location: admin.php', true, 303);
        exit;
    } elseif (!empty($_SESSION['admin']) && in_array($action, ['lu', 'supprimer'], true)) {
        $id = (int) ($_POST['id'] ?? 0);
        try {
            if ($action === 'lu') {
                db()->prepare('UPDATE messages SET lu = 1 - lu WHERE id = ?')->execute([$id]);
            } else {
                db()->prepare('DELETE FROM messages WHERE id = ?')->execute([$id]);
            }
        } catch (Throwable $ex) {
            error_log('admin.php : ' . $ex->getMessage());
        }
        header('Location: admin.php', true, 303);
        exit;
    }
}

require __DIR__ . '/inc/header.php';

if (empty($_SESSION['admin'])): ?>
<section class="section"><div class="wrap prose">
  <h1>Messages reçus</h1>
  <?php if ($info): ?><p class="alert alert-err" role="alert"><?= e($info) ?></p><?php endif; ?>
  <form class="form" method="post">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="action" value="login">
    <div class="field"><label for="mdp">Mot de passe</label>
      <input id="mdp" name="mdp" type="password" autocomplete="current-password" required></div>
    <button class="btn" type="submit">Se connecter</button>
  </form>
</div></section>
<?php else:
    $messages = null;
    try {
        $messages = db()->query('SELECT id, nom, email, message, cree_le, lu FROM messages ORDER BY cree_le DESC')->fetchAll();
    } catch (Throwable $ex) {
        error_log('admin.php : ' . $ex->getMessage());
    } ?>
<section class="section"><div class="wrap">
  <div class="admin-bar">
    <h1>Messages reçus</h1>
    <form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <button class="btn btn-ghost" name="action" value="logout">Se déconnecter</button></form>
  </div>
  <?php if ($messages === null): ?>
    <p class="alert alert-err">Impossible de lire la base de données. Vérifiez <code>config.php</code> et que la table <code>messages</code> existe (fichier <code>sql/schema.sql</code>).</p>
  <?php elseif (!$messages): ?>
    <p>Aucun message pour le moment.</p>
  <?php else: ?>
    <ul class="messages">
    <?php foreach ($messages as $m): ?>
      <li class="msg<?= $m['lu'] ? ' msg-lu' : '' ?>">
        <p class="msg-head"><strong><?= e($m['nom']) ?></strong> · <a href="mailto:<?= e($m['email']) ?>"><?= e($m['email']) ?></a>
          · <time datetime="<?= e(str_replace(' ', 'T', $m['cree_le'])) ?>"><?= e(date('d/m/Y H:i', strtotime($m['cree_le']))) ?></time>
          <?= $m['lu'] ? '' : '<span class="badge">nouveau</span>' ?></p>
        <p class="msg-body"><?= nl2br(e($m['message'])) ?></p>
        <form method="post" class="msg-actions">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
          <button class="btn btn-ghost" name="action" value="lu"><?= $m['lu'] ? 'Marquer non lu' : 'Marquer lu' ?></button>
          <button class="btn btn-ghost btn-danger" name="action" value="supprimer" onclick="return confirm('Supprimer ce message ?')">Supprimer</button>
        </form>
      </li>
    <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</div></section>
<?php endif;
require __DIR__ . '/inc/footer.php';
