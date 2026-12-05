<?php
/*
 * MODÈLE DE CONFIGURATION
 * 1. Copiez ce fichier sous le nom config.php (dans le même dossier).
 * 2. Remplissez les valeurs avec celles fournies par votre hébergeur.
 * Ne partagez jamais config.php : il contient votre mot de passe MySQL.
 */
return [
    'db' => [
        // Remplacez localhost et nom_de_la_base par les valeurs de l'hébergeur.
        'dsn'  => 'mysql:host=localhost;dbname=nom_de_la_base;charset=utf8mb4',
        'user' => 'utilisateur_mysql',
        'pass' => 'mot_de_passe_mysql',
    ],

    // Adresse qui reçoit un e-mail à chaque nouveau message.
    // Laissez vide ('') pour ne rien recevoir par e-mail : les messages restent
    // consultables sur la page admin.php. L'envoi dépend de l'hébergeur.
    'notification_email' => '',

    // Empreinte du mot de passe de la page admin.php.
    // Pour l'obtenir : ouvrez admin.php dans le navigateur, et suivez les instructions.
    'admin_password_hash' => '',
];
