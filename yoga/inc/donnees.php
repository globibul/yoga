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
    'association'      => 'OMI',             // nom affiché (titre, en-tête, pied de page)
    'denomination'     => 'OMI',             // titre officiel de l'association (annonce au JO), utilisé dans les mentions légales
    'nom'              => 'Boris Chevalier', // enseignant (À propos, pied de page)
    'email'            => 'trans123@club.fr',
    'email_formulaire' => 'chevalier.boris@gmail.com', // reçoit les messages du formulaire (non affichée sur le site)
    'telephone'        => '01 64 29 53 73',   // OBLIGATOIRE pour une personne morale (LCEN, art. 1-1) : affiché dans les mentions légales uniquement

    // --- Infos pratiques ---
    'ville'            => 'Paris Sud',
    // Communes où ont lieu les cours (référencement local : titre, description, page d'accueil)
    'communes'         => ['Malakoff', 'Vanves', 'Châtillon', 'Montrouge'],
    // Google Search Console : valeur content="…" de la balise de validation (méthode « Balise HTML »), ou null
    'google_verification' => null,
    'horaire_vendredi' => 'De 18 h 30 à 20 h 30',
    'duree_seance'     => 'De 1 h 15 à 2 h 30 selon les séances',
    'places'           => 4,      // nombre de places du cours du vendredi
    'tarifs'           => 'Établis en fonction du cours et fixés à l\'avance',
    'tapis_fourni'     => null,   // ex. 'Les tapis sont fournis.'
    'cours_essai'      => null,   // conditions d'un cours d'essai

    // --- Formation ---
    'organisme_prepa_mentale' => null, // facultatif : organisme et année ; null = rien d'affiché

    // --- Mentions légales ---
    // Source : entreprendre.service-public.gouv.fr/vosdroits/F37351 (vérifié le 13 octobre 2026)
    // Le site est édité par une association (personne morale).
    'forme_juridique'  => 'Association déclarée (loi du 1er juillet 1901)',   // ex. 'Association déclarée (loi du 1er juillet 1901)' ; en Alsace-Moselle : association inscrite (droit local)
    'siege_social'     => '2 rue Pasteur, 77620 Bransles',   // adresse du siège social de l'association (obligatoire)
    'rna'              => 'W774010658',   // numéro RNA, format W + 9 chiffres
    'declaration'      => 'sous-préfecture de Fontainebleau, le 13 septembre 2026 (parution n° 20260038, annonce n° 2157)',
    'siret'            => 'Non attribué',   // 14 chiffres si l'association en obtient un
    'tva'              => 'Non applicable',   // numéro de TVA intracommunautaire, ou 'Non applicable' si l'association n'y est pas assujettie
    'directeur_publication' => 'Boris Chevalier', // représentant légal de l'association
    // Source : gandi.net/fr/about-us (lu le 6 décembre 2026). Hébergement situé en France ; si votre offre est au Luxembourg, c'est Gandi International SARL.
    'hebergeur_nom'    => 'Gandi SAS',
    'hebergeur_adresse' => '63-65 boulevard Masséna, 75013 Paris, France',  // adresse postale de l'hébergeur
    'hebergeur_telephone' => '+33 1 70 37 76 61', // téléphone de l'hébergeur

    // --- Confidentialité ---
    'base_legale'      => 'Intérêt légitime de l\'association à répondre aux demandes qui lui sont adressées (article 6, paragraphe 1, point f, du RGPD)',
    'prestataires'     => 'Gandi SAS, hébergeur du site et de la base de données ; Google (messagerie Gmail, qui reçoit les messages du formulaire) ; le fournisseur de la messagerie de l\'association (adresse club.fr)',
    'conservation'     => 'Le temps nécessaire pour traiter la demande et en assurer le suivi, puis 3 ans au plus après le dernier échange',   // à respecter : supprimer les messages anciens depuis admin.php
    'transferts_hors_ue' => 'Le site et sa base de données sont hébergés en France. Les messages du formulaire sont transmis à une messagerie Gmail (Google), qui peut traiter des données hors de l\'Union européenne, notamment aux États-Unis ; Google indique encadrer ces transferts par des garanties prévues par le RGPD',
];
