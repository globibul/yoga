<?php
/*
 * ============================================================
 *  INFORMATIONS À COMPLÉTER
 * ============================================================
 *  Remplacez chaque null par la valeur entre guillemets, par exemple :
 *      'horaire_vendredi' => '18 h 30 – 20 h',
 *  Tant qu'une valeur vaut null, le site affiche « [À COMPLÉTER] »
 *  en surbrillance. Aucune ne doit rester une fois le site en ligne.
 *  Source des textes : document « Yoga – Contenus du site web ».
 * ============================================================
 */

return [
    // --- Identité et contact ---
    'nom'              => 'Boris Chevalier',
    'email'            => 'chevalier.boris@gmail.com',
    'telephone'        => null,   // ex. '06 12 34 56 78'

    // --- Infos pratiques ---
    'ville'            => 'Paris Sud',
    'horaire_vendredi' => null,
    'duree_seance'     => null,
    'places'           => null,   // nombre de places du cours du vendredi
    'tarifs'           => null,
    'zone_remplacements' => null,
    'tapis_fourni'     => null,   // ex. 'Les tapis sont fournis.'
    'cours_essai'      => null,   // conditions d'un cours d'essai

    // --- Formation ---
    'organisme_prepa_mentale' => null, // organisme et année, si vous souhaitez les afficher

    // --- Mentions légales ---
    'statut_juridique' => null,   // ex. 'Entrepreneur individuel (EI)'
    'siret'            => null,   // 14 chiffres
    'immatriculation'  => null,   // RNE ou RCS selon l'activité
    'adresse_domiciliation' => null,
    'tva'              => null,   // 'Non applicable' si vous n'êtes pas assujetti
    'hebergeur'        => null,   // nom, adresse, téléphone de l'hébergeur
    'cgv'              => null,   // obligatoires si vous vendez à des particuliers via le site

    // --- Confidentialité ---
    'base_legale'      => null,
    'prestataires'     => null,   // hébergeur, messagerie…
    'conservation'     => null,   // durée de conservation des messages
    'transferts_hors_ue' => null,
];
