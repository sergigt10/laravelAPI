<?php

    $languages = ['cat', 'esp', 'eng'];

    return [
        // Llista d'idiomes disponibles al panell de control
        'languages' => $languages,

        // Mapatge de codis ISO (Laravel/Navegador).
        'locales_map' => [
            'ca' => 'cat',
            'es' => 'esp',
            'en' => 'eng',
        ],

        // Noms amigables per els missatges d'error
        'languages_names' => [
            'cat' => 'Català',
            'esp' => 'Castellà',
            'eng' => 'Anglès',
        ],

        // Camps amb faltes de la base de dades
        'cercar' => ['titol', 'descripcio', 'opinio', 'accordion', 'capcalera', 'boto', '_'],
        'substituir' => ['títol', 'descripció', 'opinió', 'acordió', 'capçalera', 'botó',' '],

        // Configuració del disc d'emmagatzematge
        'disk' => 'public',
    ];