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
    'places'           => 4,      // nombre de places du cours du vendredi
    'tarifs'           => null,
    'zone_remplacements' => null,
    'tapis_fourni'     => null,   // ex. 'Les tapis sont fournis.'
    'cours_essai'      => null,   // conditions d'un cours d'essai

    // --- Formation ---
    'organisme_prepa_mentale' => null, // facultatif : organisme et année ; null = rien d'affiché

    // --- Mentions légales ---
    // Source : entreprendre.service-public.gouv.fr/vosdroits/F37351 (vérifié le 13 octobre 2026)
    'statut_juridique' => null,   // ex. 'Entrepreneur individuel (EI)' ; « EI » est obligatoire pour un entrepreneur individuel
    'adresse_domiciliation' => null, // adresse de domiciliation de l'entreprise (obligatoire)
    'siret'            => null,   // 14 chiffres
    'rne'              => null,   // numéro d'immatriculation au RNE (registre national des entreprises)
    'tva'              => null,   // numéro de TVA intracommunautaire, ou 'Non applicable' si vous n'êtes pas assujetti
    'directeur_publication' => 'Boris Chevalier',
    'hebergeur_nom'    => 'Gandi SAS',  // à vérifier dans votre espace Gandi
    'hebergeur_adresse' => null,  // adresse postale de l'hébergeur
    'hebergeur_telephone' => null, // téléphone de l'hébergeur

    // --- Confidentialité ---
    'base_legale'      => null,
    'prestataires'     => null,   // hébergeur, messagerie…
    'conservation'     => null,   // durée de conservation des messages
    'transferts_hors_ue' => null,
];
