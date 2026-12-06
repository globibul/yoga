<?php
/*
 * Traitement du formulaire de contact :
 * vérifications, enregistrement dans MySQL (si disponible) et envoi par e-mail.
 * Le message est accepté si au moins l'un des deux fonctionne.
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
    // 1. Enregistrement dans MySQL (si config.php et la base sont en place).
    $enregistre = false;
    try {
        $stmt = db()->prepare('INSERT INTO messages (nom, email, message, cree_le) VALUES (?, ?, ?, ?)');
        $stmt->execute([$nom, $email, $message, date('Y-m-d H:i:s')]);
        $enregistre = true;
    } catch (Throwable $ex) {
        error_log('Formulaire de contact (base) : ' . $ex->getMessage());
    }

    // 2. Envoi par e-mail : à notification_email (config.php) s'il est rempli,
    //    sinon à email_formulaire (inc/donnees.php), sinon à l'adresse de contact du site.
    $envoye = false;
    $dest = (string) (config()['notification_email'] ?? '');
    if ($dest === '') {
        $dest = (string) ($D['email_formulaire'] ?? $D['email']);
    }
    if (function_exists('mail') && filter_var($dest, FILTER_VALIDATE_EMAIL)) {
        // Expéditeur sur le domaine du site (meilleure délivrabilité) ; nom d'hôte nettoyé.
        $hote = preg_replace('/^www\./', '', strtolower(preg_replace('/[^A-Za-z0-9.-]/', '', explode(':', (string) ($_SERVER['HTTP_HOST'] ?? ''))[0])));
        $sujet = '=?UTF-8?B?' . base64_encode('Demande cours de yoga – ' . $nom) . '?=';
        $corps = "Nom : $nom\nE-mail : $email\n\n$message\n\n-- \nEnvoyé depuis le formulaire de contact du site. Répondez directement à ce message pour écrire à l'expéditeur.\n";
        $entetes = "MIME-Version: 1.0\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: 8bit\r\n";
        if ($hote !== '' && strpos($hote, '.') !== false) {
            $entetes .= 'From: =?UTF-8?B?' . base64_encode('Site ' . $D['association']) . '?= <no-reply@' . $hote . ">\r\n";
        }
        // L'adresse du visiteur a été validée plus haut : pas de risque d'injection d'en-tête.
        $entetes .= 'Reply-To: ' . $email . "\r\n";
        $envoye = @mail($dest, $sujet, $corps, $entetes);
        if (!$envoye) {
            error_log('Formulaire de contact : la fonction mail() a échoué.');
        }
    }

    if (!$enregistre && !$envoye) {
        $erreurs[] = 'Un problème technique empêche l\'envoi. Merci de réessayer un peu plus tard.';
    }
}

if (!$erreurs) {
    $_SESSION['contact_flash'] = ['ok' => true];
} else {
    $_SESSION['contact_flash'] = [
        'erreurs' => $erreurs,
        'ancien'  => ['nom' => $nom, 'email' => $email, 'message' => $message],
    ];
}

header('Location: index.php#form-retour', true, 303);
exit;
