<?php
/*
 * Traitement du formulaire de contact :
 * vérifications, enregistrement dans MySQL, e-mail de notification (facultatif).
 */
require __DIR__ . '/inc/bootstrap.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: index.php#contact');
    exit;
}

start_session();

$nom     = trim((string) ($_POST['nom'] ?? ''));
$email   = trim((string) ($_POST['email'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));
$erreurs = [];

// Protections anti-robots : jeton de session, champ piège, délai minimal.
$robot = !csrf_ok($_POST['csrf'] ?? null)
    || ($_POST['site_web'] ?? '') !== ''
    || (time() - (int) ($_POST['t'] ?? 0)) < 3;

if ($robot) {
    $erreurs[] = 'La vérification de sécurité a échoué. Rechargez la page et réessayez.';
} else {
    if ($nom === '' || mb_strlen($nom) > 100) {
        $erreurs[] = 'Indiquez votre nom (100 caractères au maximum).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) {
        $erreurs[] = 'Indiquez une adresse e-mail valide.';
    }
    if ($message === '' || mb_strlen($message) > 5000) {
        $erreurs[] = 'Écrivez un message (5000 caractères au maximum).';
    }
}

if (!$erreurs) {
    try {
        $stmt = db()->prepare('INSERT INTO messages (nom, email, message, cree_le) VALUES (?, ?, ?, ?)');
        $stmt->execute([$nom, $email, $message, date('Y-m-d H:i:s')]);
    } catch (Throwable $ex) {
        error_log('Formulaire de contact : ' . $ex->getMessage());
        $erreurs[] = 'Un problème technique empêche l\'envoi. Merci de réessayer un peu plus tard.';
    }
}

if (!$erreurs) {
    // Notification par e-mail, seulement si une adresse est indiquée dans config.php.
    $dest = config()['notification_email'] ?? '';
    if ($dest !== '' && function_exists('mail')) {
        $sujet = '=?UTF-8?B?' . base64_encode('Nouveau message du site yoga : ' . $nom) . '?=';
        $corps = "Nom : $nom\nE-mail : $email\n\n$message\n";
        $entetes = "Content-Type: text/plain; charset=UTF-8\r\n";
        // L'adresse du visiteur n'est mise en Reply-To que si elle est valide (vérifiée plus haut).
        $entetes .= 'Reply-To: ' . $email . "\r\n";
        @mail($dest, $sujet, $corps, $entetes);
    }
    $_SESSION['contact_flash'] = ['ok' => true];
} else {
    $_SESSION['contact_flash'] = [
        'erreurs' => $erreurs,
        'ancien'  => ['nom' => $nom, 'email' => $email, 'message' => $message],
    ];
}

header('Location: index.php#form-retour', true, 303);
exit;
