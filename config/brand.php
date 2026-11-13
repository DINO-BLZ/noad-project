<?php

/*
|--------------------------------------------------------------------------
| NOAD — Configuration marque & réseaux sociaux
|--------------------------------------------------------------------------
|
| Une seule source de vérité pour tous les liens sociaux et les
| coordonnées de contact. Utilisez les variables d'environnement
| correspondantes dans .env pour surcharger en production.
|
| Usage dans les vues Blade :
|   config('brand.social.instagram')
|   config('brand.contact.instagram_handle')
|
*/

return [

    /*
    |----------------------------------------------------------------------
    | Identité
    |----------------------------------------------------------------------
    */
    'name'    => env('BRAND_NAME', 'NOAD'),
    'tagline' => env('BRAND_TAGLINE', 'NO ADVANTAGE'),
    'slogan'  => env('BRAND_SLOGAN', 'DEFEND YOUR PRINCIPLES'),
    'domain'  => env('BRAND_DOMAIN', 'noad.dz'),

    /*
    |----------------------------------------------------------------------
    | Réseaux sociaux
    | Laisser null pour masquer le lien dans le footer / la page contact.
    |----------------------------------------------------------------------
    */
    'social' => [
        'instagram' => env('BRAND_INSTAGRAM', 'https://www.instagram.com/noad.off'),
        'tiktok'    => env('BRAND_TIKTOK',    null),
        'youtube'   => env('BRAND_YOUTUBE',   null),
        'x'         => env('BRAND_X',         null),
    ],

    /*
    |----------------------------------------------------------------------
    | Contact
    |----------------------------------------------------------------------
    */
    'contact' => [
        'instagram_handle' => env('BRAND_INSTAGRAM_HANDLE', '@noad.off'),
        'instagram_url'    => env('BRAND_INSTAGRAM', 'https://www.instagram.com/noad.off'),
        // Décommentez et remplissez quand vous aurez un email professionnel :
        // 'email'         => env('BRAND_EMAIL', null),
        // 'whatsapp'      => env('BRAND_WHATSAPP', null),
    ],

];
