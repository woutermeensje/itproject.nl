<?php

/*
|--------------------------------------------------------------------------
| Cablemanagement.nl (merk op de site: ITproject.nl)
|--------------------------------------------------------------------------
|
| Vaste gegevens van de site: contact, menu en footer.
| Menu en footer zijn overgenomen van de WordPress-site (december 2026).
|
*/

return [

    'name' => env('SITE_NAME', 'ITproject.nl'),

    'slogan' => 'IT projecten uitbesteden',

    // Pagina's die we niet meer tonen, ook al staan ze nog in WordPress.
    // De oude URL stuurt permanent (301) door, zodat Google en oude links netjes ergens uitkomen.
    // null = geen vervangende pagina: de URL geeft 410 (bestaat niet meer).
    // `php artisan wp:import` slaat ze over en haalt ze uit de database.
    'removed' => [
        'tarieven' => '/project-bespreken/',
        'werken-bij' => '/vacatures/',
        'inschrijven' => '/vacatures/',
        'solliciteren' => '/vacatures/',
        'recruitment-blogs' => null,
    ],

    // Bron voor `php artisan wp:import`
    'wordpress_url' => env('WORDPRESS_URL', 'https://cablemanagement.nl'),

    // Waar /wp-content/uploads/... vandaan komt. Leeg = dit domein zelf.
    'media_url' => rtrim((string) env('MEDIA_URL', ''), '/'),

    'company' => [
        'name' => 'ITproject.nl',
        'phone' => '085 239 2040',
        'phone_link' => '+31852392040',
        // Hét e-mailadres van de site (CONTACT_EMAIL in .env): staat op alle pagina's en hier komen contactberichten binnen.
        'email' => env('CONTACT_EMAIL', 'projecten@itproject.nl'),
        'address' => 'Veenland 31, 2291 NS Wateringen',
        'hours' => 'Werkdagen 08.00 - 18.00 uur',
        'kvk' => null, // [WOUTER: KvK-nummer invullen]
    ],

    // Keuzes bij "Waar wil je het over hebben?" (formulier op /project-bespreken/)
    'subjects' => [
        'Hardware migratie', 'Software migratie', 'Floorwalkers', 'Werkplek inrichting',
        'ICT verhuizing', 'Cable management', 'Hardware transport', 'Hardware uitrol', 'Overige',
    ],

    /*
    |--------------------------------------------------------------------------
    | Hoofdmenu (zelfde als de WordPress-site)
    |--------------------------------------------------------------------------
    */

    'menu' => [
        ['label' => 'Diensten', 'url' => '/diensten/', 'overview' => 'Alle diensten', 'children' => [
            ['label' => 'Hardware uitrol', 'url' => '/hardware-uitrol/'],
            ['label' => 'Hardware inventarisatie', 'url' => '/hardware-inventarisatie/'],
            ['label' => 'Hardware transport', 'url' => '/hardware-transport/'],
            ['label' => 'Cablemanagement', 'url' => '/cablemanagement/'],
            ['label' => 'Floorwalkers', 'url' => '/floorwalkers/'],
            ['label' => 'Software migratie', 'url' => '/software-migratie/'],
            ['label' => 'Hardware migratie', 'url' => '/hardware-migratie/'],
        ]],
        ['label' => 'Ons team', 'url' => '/ons-team/'],
        ['label' => 'Vacatures', 'url' => '/vacatures/'],
        ['label' => 'Projecten', 'url' => '/projecten/'],
        ['label' => 'Contact', 'url' => '/contact/', 'overview' => 'Contactgegevens', 'children' => [
            ['label' => 'Project bespreken', 'url' => '/project-bespreken/'],
            ['label' => 'Planning', 'url' => '/planning/'],
            ['label' => 'Montage', 'url' => '/montage/'],
        ]],
    ],

    /*
    |--------------------------------------------------------------------------
    | Footer: de merk- en contactkolom staan in de view.
    |--------------------------------------------------------------------------
    */

    'footer' => [
        [
            ['title' => 'Diensten', 'links' => [
                ['label' => 'Hardware migraties', 'url' => '/hardware-migratie/'],
                ['label' => 'Software migratie', 'url' => '/software-migratie/'],
                ['label' => 'Werkplek inrichtingen', 'url' => '/werkplek-inrichting/'],
                ['label' => 'ICT verhuizingen', 'url' => '/ict-verhuizing/'],
                ['label' => 'Cable management', 'url' => '/cablemanagement/'],
                ['label' => 'Floorwalkers', 'url' => '/floorwalkers/'],
                ['label' => 'Hardware transport', 'url' => '/hardware-transport/'],
                ['label' => 'POS installatie', 'url' => '/pos-laten-vervangen/'],
            ]],
        ],
        [
            ['title' => 'Opties', 'links' => [
                ['label' => 'Alle diensten', 'url' => '/diensten/'],
                ['label' => 'Montage', 'url' => '/montage/'],
                ['label' => 'Planning', 'url' => '/planning/'],
                ['label' => 'Producten', 'url' => '/producten/'],
                ['label' => 'Merken', 'url' => '/merken/'],
            ]],
            ['title' => 'Kennismaken?', 'links' => [
                ['label' => 'Project bespreken', 'url' => '/project-bespreken/'],
                ['label' => 'Informatie aanvragen', 'url' => '/informatie-aanvragen/'],
            ]],
        ],
        [
            ['title' => 'Over ons', 'links' => [
                ['label' => 'Ons team', 'url' => '/ons-team/'],
                ['label' => 'Projecten', 'url' => '/projecten/'],
            ]],
            ['title' => 'Werken bij', 'links' => [
                ['label' => 'Vacatures', 'url' => '/vacatures/'],
            ]],
        ],
    ],

    'network' => [
        'Studentinhuren.nl' => 'https://studentinhuren.nl/',
        'Projectmeubelshop.nl' => 'https://projectmeubelshop.nl/',
        'ModulaireHuisvesting.nl' => 'https://modulairehuisvesting.nl/',
    ],

];
