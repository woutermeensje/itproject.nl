<?php

/*
|--------------------------------------------------------------------------
| SEO per pagina (volgens SEO.md)
|--------------------------------------------------------------------------
|
| Deze instellingen gaan vóór wat `php artisan wp:import` uit Yoast haalt,
| zodat een nieuwe import ze niet overschrijft.
|
| - Titel: hoofdzoekwoord vooraan, merknaam achteraan, één scheidingsteken, ± 50-60 tekens.
| - Beschrijving: 120-155 tekens, feitelijk, alleen wat je op de pagina terugvindt.
|   Geen beschrijving is beter dan een dubbele of nietszeggende: dan kiest Google zelf.
| - Pagina's zonder (of met heel weinig) tekst krijgen bewust geen beschrijving.
|
*/

return [

    // Standaard deelafbeelding (og:image) voor pagina's zonder eigen afbeelding.
    'default_image' => '/images/homepage-itproject.webp',
    'default_image_alt' => 'Team van ITproject.nl aan het werk op een kantoor',
    'home_feature_image' => '/images/itproject-team-overleg-opdrachtgever-1024.webp',

    'pages' => [
        '' => [
            'title' => 'IT-projecten en werkzaamheden uitbesteden - ITproject.nl',
            'description' => 'Besteed je IT-project uit aan ITproject.nl. We plaatsen en verhuizen hardware, werken kabels weg en zetten floorwalkers in bij een migratie.',
        ],
        'bureaukabels-laten-wegwerken' => [
            'title' => 'Bureaukabels laten wegwerken in kabelgoten - ITproject.nl',
            'description' => 'Laat losse bureaukabels wegwerken met kabelgoten, kabelklemmen en geleiders. Inclusief advies over elektrificatie en de indeling van de bekabeling.',
        ],
        'cablemanagement' => [
            'title' => 'Cablemanagement uitbesteden - ITproject.nl',
            'description' => 'Wil je cablemanagement uitbesteden? We koppelen apparatuur op je werkplekken los, werken de kabels weg, sluiten alles weer aan en testen de aansluitingen.',
        ],
        'contact' => [
            'noindex' => false, // stond in Yoast op noindex; geïndexeerd voor zoekopdrachten op de merknaam
            'title' => 'Contact en openingstijden in Wateringen - ITproject.nl',
            'description' => 'Neem contact op via 085 239 2040 of '.env('CONTACT_EMAIL', 'projecten@itproject.nl').'. Je bereikt ons op werkdagen van 08.00 tot 18.00 uur in Wateringen.',
        ],
        'diensten' => [
            'title' => 'IT-diensten voor werkplekken en migraties - ITproject.nl',
            'description' => 'Kies de IT-diensten voor je project. Je vindt hier hulp bij werkplekverhuizingen, hardware-uitrol, kabelmanagement en softwaremigraties.',
        ],
        'floorwalkers' => [
            'title' => 'Floorwalkers inhuren bij een migratie - ITproject.nl',
            'description' => 'Floorwalkers begeleiden medewerkers op de werkvloer bij een overstap naar nieuwe software, zoals een ERP-systeem, Microsoft 365 of een kassasysteem.',
        ],
        'hardware-inventarisatie' => [
            'title' => 'Hardware-inventarisatie per locatie - ITproject.nl',
            'description' => 'Laat een hardware-inventarisatie uitvoeren vóór je verhuizing of migratie. We controleren en registreren de apparatuur per locatie.',
        ],
        'hardware-migratie' => [
            'title' => 'Hardwaremigratie voor je werkplekken - ITproject.nl',
            'description' => 'Bij een hardwaremigratie koppelen we je huidige apparatuur los, plaatsen we nieuwe hardware en werken we de kabels weg per werkplek.',
        ],
        'hardware-transport' => [
            'title' => 'Hardware transport - ITproject.nl',
        ],
        'hardware-uitrol' => [
            'title' => 'Hardware-uitrol op één of meer locaties - ITproject.nl',
            'description' => 'Plan je een hardware-uitrol in een groot pand of op meerdere locaties? We helpen je met de planning, plaatsing, installatie en bekabeling.',
        ],
        'ict-verhuizing' => [
            'title' => 'ICT-verhuizing van apparatuur en kabels - ITproject.nl',
            'description' => 'Bij je ICT-verhuizing verplaatsen we hardware, schermen en bekabeling naar de nieuwe locatie. We labelen, sluiten aan en testen per werkplek.',
        ],
        'informatie-aanvragen' => [
            'title' => 'Informatie aanvragen - ITproject.nl',
        ],
        'merken' => [
            'title' => 'Merken Bachmann, Euroseats en A&H Meyer - ITproject.nl',
            'description' => 'Op deze pagina vind je de merken Bachmann, Euroseats en A&H Meyer. Heb je vragen over een merk voor je project? Neem contact op met ITproject.nl.',
        ],
        'ons-team' => [
            'title' => 'Ons team voor IT-projecten en hardware - ITproject.nl',
            'description' => 'Het team van ITproject.nl helpt bij de uitrol, migratie en installatie van hardware. Bekijk de opdrachtgevers en bespreek je IT-project.',
        ],
        'planning' => [
            'title' => 'Planning van je IT-project bespreken - ITproject.nl',
            'description' => 'Heb je vragen over de planning van je IT-project of zoek je extra ondersteuning? Stuur een bericht of bespreek je planning met ITproject.nl.',
        ],
        'producten' => [
            'title' => 'Cable management producten - ITproject.nl',
        ],
        'project-bespreken' => [
            'title' => 'Project bespreken - ITproject.nl',
            'description' => 'Vertel via het formulier om welk IT-project het gaat, zoals een hardware migratie, ICT verhuizing of floorwalkers. Of mail '.env('CONTACT_EMAIL', 'projecten@itproject.nl').'.',
        ],
        'project-kinderopvang-2samen' => [
            'title' => '250 werkplekken vervangen bij 2Samen - ITproject.nl',
            'description' => 'Bij Kinderopvang 2Samen vervingen we schermen, monitorarmen, toetsenborden en muizen op ongeveer 250 werkplekken: van pilot tot resultaat.',
        ],
        'projecten' => [
            'title' => 'Projecten en opdrachtgevers - ITproject.nl',
            'description' => 'Bekijk de projecten voor onder meer Brainwash en Gemeente Waterland. Lees hoe we bij Kinderopvang 2Samen circa 250 werkplekken vervingen.',
        ],
        'software-migratie' => [
            'title' => 'Softwaremigratie naar ERP of Microsoft 365 - ITproject.nl',
            'description' => 'Bij je softwaremigratie naar ERP, CRM of Microsoft 365 helpen we met installatie en configuratie. We testen koppelingen en begeleiden je medewerkers.',
        ],
        'werkplek-inrichting' => [
            'title' => 'Werkplekinrichting met IT en bekabeling - ITproject.nl',
            'description' => 'Besteed je werkplekinrichting uit. We plaatsen monitoren, monitorarmen en dockingstations, werken kabels weg en testen de aansluitingen.',
        ],
        // Eigen pagina (geen WordPress). Noindex tot de tekst erop staat: dan 'noindex' weghalen.
        'vacatures' => [
            'noindex' => true,
            'title' => 'Vacatures - ITproject.nl',
        ],
        'werkplek-verhuizing' => [
            'title' => 'Werkplekverhuizing met meubilair en IT - ITproject.nl',
            'description' => 'Laat je werkplekverhuizing uitvoeren door ITproject.nl. We verhuizen bureaus, stoelen en hardware, werken kabels weg en sluiten de apparatuur weer aan.',
        ],
    ],

    /*
    | Lokale afbeeldingen (WebP) in public/images, in plaats van de oude WordPress-uploads.
    | Sleutel = oude bestandsnaam zonder formaat (-1024x683) en extensie; waarde = nieuwe naam.
    | Omzetten: `php artisan images:webp /pad/naar/wp-content/uploads` (maakt public/images/<naam>-<breedte>.webp).
    | Zolang een bestand nog niet is omgezet, komt de afbeelding van MEDIA_URL.
    */
    'images' => [
        'ChatGPT-Image-Feb-5-2026-04_21_55-PM' => 'itproject-team-overleg-opdrachtgever',
        'ChatGPT-Image-Feb-5-2026-04_21_55-PM-1' => 'itproject-team-overleg-opdrachtgever',
        'ChatGPT-Image-Feb-5-2026-04_21_55-PM-2' => 'itproject-team-overleg-opdrachtgever',
        'ChatGPT-Image-Feb-5-2026-04_21_55-PM-3' => 'itproject-team-overleg-opdrachtgever',
        'ChatGPT-Image-Feb-13-2026-11_13_21-AM' => 'werkplek-twee-monitoren-kantoor',
        'ChatGPT-Image-Feb-13-2026-11_13_21-AM-1' => 'werkplek-twee-monitoren-kantoor',
        'ChatGPT-Image-Feb-13-2026-11_01_57-AM' => 'floorwalker-helpt-medewerker',
        'ChatGPT-Image-Feb-5-2026-04_03_14-PM-1' => 'hardware-uitpakken-kantoor',
        'ChatGPT-Image-Feb-5-2026-06_50_25-PM' => 'hardware-uitrol-kantoor',
        'Schermafbeelding-2024-02-09-om-21.26.58' => 'netwerkkabels-kantoorvloer',
        'ad3fd766-a3bc-470a-9b19-ac73c1bdec17' => 'kantoorverhuizing-rolcontainer-dozen',
        '896f8bab-61ee-42d9-9c72-653553f5610e' => 'bureaus-dubbele-monitoren',
        '7d931924-15d0-475f-880b-8ecded0b6fc1' => 'werkplekken-monitorarmen-verhuizing',
        'DSC03464' => 'kabels-wegwerken-onder-bureau',
        'DSC03506' => 'bureaukabels-wegwerken',
        'DSC03508' => 'kabelmanagement-werkplek',
        '40c447fd-165b-4b8f-87da-d0bc8e974eba' => 'werkplek-inrichting-kantoor',
        'WhatsApp-Image-2024-10-31-at-20.03.46' => 'ict-verhuizing-kantoor',
        '2Samen-logo-' => 'logo-2samen',
        'Gemeente-Waterland-logo-' => 'logo-gemeente-waterland',
        'Provalliance-nederland' => 'logo-provalliance',
        'opsolder-logo' => 'logo-museum-opsolder',
        'images' => 'logo-brainwash',
        'Bachmann-logo-' => 'logo-bachmann',
        'euroseats-one-stop-office-shop_9407514447271' => 'logo-euroseats',
        'AH-Meyer-Logo-' => 'logo-ah-meyer',
    ],

    /*
    | Alt-teksten: beschrijven wat er op de afbeelding te zien is.
    | Sleutel = bestandsnaam zonder WordPress-formaat (-1024x683) en extensie.
    */
    'image_alts' => [
        'ChatGPT-Image-Feb-5-2026-04_21_55-PM' => 'Twee medewerkers in ITproject.nl-shirts in overleg met een opdrachtgever op kantoor',
        'ChatGPT-Image-Feb-5-2026-04_21_55-PM-1' => 'Twee medewerkers in ITproject.nl-shirts in overleg met een opdrachtgever op kantoor',
        'ChatGPT-Image-Feb-5-2026-04_21_55-PM-2' => 'Twee medewerkers in ITproject.nl-shirts in overleg met een opdrachtgever op kantoor',
        'ChatGPT-Image-Feb-5-2026-04_21_55-PM-3' => 'Twee medewerkers in ITproject.nl-shirts in overleg met een opdrachtgever op kantoor',
        'ChatGPT-Image-Feb-13-2026-11_13_21-AM-1' => 'Bureau met twee monitoren, een laptop, toetsenbord en muis in een kantoor',
        'ChatGPT-Image-Feb-13-2026-11_13_21-AM' => 'Bureau met twee monitoren, een laptop, toetsenbord en muis in een kantoor',
        'ChatGPT-Image-Feb-13-2026-11_01_57-AM' => 'Floorwalker helpt een medewerker met nieuwe software op zijn computer',
        'ChatGPT-Image-Feb-5-2026-04_03_14-PM-1' => 'Medewerker in ITproject.nl-shirt pakt nieuwe hardware uit op een kantoorvloer',
        'Schermafbeelding-2024-02-09-om-21.26.58' => 'Medewerker hurkt op een lege kantoorvloer met netwerkkabels in zijn handen',
        'ad3fd766-a3bc-470a-9b19-ac73c1bdec17' => 'Kantoor tijdens een verhuizing, met een rolcontainer vol dozen in de gang',
        '896f8bab-61ee-42d9-9c72-653553f5610e' => 'Rij bureaus met dubbele monitoren en toetsenborden in een kantoor',
        '7d931924-15d0-475f-880b-8ecded0b6fc1' => 'Kantoor met nieuwe werkplekken en een rolcontainer met dozen monitorarmen',
        'DSC03464' => 'Monteur ligt onder een bureau en werkt kabels weg in een kabelgoot',
        '2Samen-logo-' => 'Logo van Kinderopvang 2Samen',
        'Gemeente-Waterland-logo-' => 'Logo van Gemeente Waterland',
        'Provalliance-nederland' => 'Logo van Provalliance Nederland',
        'opsolder-logo' => 'Logo van Museum Opsolder',
        'images' => 'Logo van Brainwash kappers',
        'Bachmann-logo-' => 'Logo van Bachmann',
        'euroseats-one-stop-office-shop_9407514447271' => 'Logo van Euroseats',
        'AH-Meyer-Logo-' => 'Logo van A&H Meyer',
    ],

    /*
    | Bovenliggende pagina in het kruimelpad, voor pagina's die niet in een submenu staan.
    | (Pagina's uit het submenu van Diensten of Contact krijgen hun categorie automatisch.)
    */
    'parents' => [
        'werkplek-inrichting' => 'diensten',
        'ict-verhuizing' => 'diensten',
        'werkplek-verhuizing' => 'diensten',
        'bureaukabels-laten-wegwerken' => 'diensten',
        'pos-laten-vervangen' => 'diensten',
        'project-kinderopvang-2samen' => 'projecten',
        'informatie-aanvragen' => 'contact',
    ],

    /*
    | Kaartjes (afbeelding + kop) linken naar de pagina waar ze over gaan.
    | Sleutel = de kop van het kaartje, kleine letters.
    */
    'card_links' => [
        'werkplek verhuizingen' => '/werkplek-verhuizing/',
        'hardware migraties' => '/hardware-migratie/',
        'kabelmanagement' => '/cablemanagement/',
        'floorwalkers' => '/floorwalkers/',
        'hardware uitrol' => '/hardware-uitrol/',
        'ict verhuizing' => '/ict-verhuizing/',
        'software migratie' => '/software-migratie/',
        'hardware transport' => '/hardware-transport/',
        'pos installatie' => '/pos-laten-vervangen/',
        '2samen' => '/project-kinderopvang-2samen/',
        'over ons' => '/ons-team/',
        'diensten' => '/diensten/',
        'projecten' => '/projecten/',
    ],

];
