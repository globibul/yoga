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
    'association'      => 'Omiplace',        // nom de l'association, éditrice du site (titre, en-tête)
    'nom'              => 'Boris Chevalier', // enseignant (À propos, pied de page)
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
    // Le site est édité par une association (personne morale).
    'forme_juridique'  => null,   // ex. 'Association déclarée (loi du 1er juillet 1901)' ; en Alsace-Moselle : association inscrite (droit local)
    'siege_social'     => null,   // adresse du siège social de l'association (obligatoire)
    'rna'              => null,   // numéro RNA, format W + 9 chiffres (donné lors de la déclaration en préfecture)
    'siret'            => null,   // 14 chiffres, seulement si l'association en a un ; sinon 'Non attribué'
    'tva'              => null,   // numéro de TVA intracommunautaire, ou 'Non applicable' si l'association n'y est pas assujettie
    'directeur_publication' => 'Boris Chevalier', // représentant légal de l'association
    'hebergeur_nom'    => 'Gandi SAS',  // à vérifier dans votre espace Gandi
    'hebergeur_adresse' => null,  // adresse postale de l'hébergeur
    'hebergeur_telephone' => null, // téléphone de l'hébergeur

    // --- Confidentialité ---
    'base_legale'      => null,
    'prestataires'     => null,   // hébergeur, messagerie…
    'conservation'     => null,   // durée de conservation des messages
    'transferts_hors_ue' => null,
];
