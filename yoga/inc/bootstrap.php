<?php
declare(strict_types=1);

// Numéro de version affiché en pied de page (format VX.Année.mois.jour.heure.minute).
const SITE_VERSION = 'V33.2026.12.13.15.30';

date_default_timezone_set('Europe/Paris');
mb_internal_encoding('UTF-8');

$D = require __DIR__ . '/donnees.php';

/** Échappe un texte pour l'afficher dans du HTML. */
function e(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Affiche la valeur, ou un repère « [À COMPLÉTER] » si elle manque. */
function val(?string $valeur, string $aide = ''): string
{
    if ($valeur !== null && trim($valeur) !== '') {
        return e($valeur);
    }
    $txt = '[À COMPLÉTER' . ($aide !== '' ? ' : ' . $aide : '') . ']';
    return '<mark class="todo">' . e($txt) . '</mark>';
}

/** Charge config.php (identifiants MySQL, etc.). Renvoie null s'il n'existe pas. */
function config(): ?array
{
    static $cfg = false;
    if ($cfg === false) {
        $f = dirname(__DIR__) . '/config.php';
        $cfg = is_file($f) ? require $f : null;
    }
    return $cfg;
}

/** Connexion PDO à la base de données. */
function db(): PDO
{
    $cfg = config();
    if (!$cfg || empty($cfg['db']['dsn'])) {
        throw new RuntimeException('Base de données non configurée (config.php).');
    }
    return new PDO($cfg['db']['dsn'], $cfg['db']['user'] ?? null, $cfg['db']['pass'] ?? null, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
}

/** Démarre la session (cookie technique, nécessaire à la sécurité du formulaire). */
function start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_name('omi_session');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function csrf_token(): string
{
    start_session();
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_ok(?string $token): bool
{
    start_session();
    return is_string($token) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}

/** Page courante, pour marquer le lien actif. */
/** « A, B, C et D » */
function liste_fr(array $mots): string
{
    $mots = array_values($mots);
    $n = count($mots);
    if ($n <= 1) {
        return (string) ($mots[0] ?? '');
    }
    return implode(', ', array_slice($mots, 0, -1)) . ' et ' . $mots[$n - 1];
}

/** Adresse absolue du dossier du site (ex. https://exemple.fr/yoga/), d'après la requête. */
function url_site(): string
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    $hote  = preg_replace('/[^A-Za-z0-9.:-]/', '', (string) ($_SERVER['HTTP_HOST'] ?? ''));
    $dir   = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    return ($https ? 'https' : 'http') . '://' . $hote . $dir . '/';
}

function page_courante(): string
{
    return basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
}
