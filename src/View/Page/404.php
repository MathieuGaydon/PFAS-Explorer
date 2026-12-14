<?php

use App\View\Component\Layout;
use App\View\Component\Link;
use App\View\Component\Paragraph;
use App\Core\Translator;

$enfants = [
    new Paragraph([
        Translator::get('not_found.message_prefix'),
        $chemin ?? '',
        Translator::get('not_found.message_suffix')
    ]),
    new Paragraph([
        new Link('/', Translator::get('not_found.back_home'))
    ])
];

echo new Layout(
    title: Translator::get('not_found.title'),
    description: Translator::get('not_found.description'),
    enfants: $enfants,
    utilisateurs: $utilisateurs ?? null,
    smTitle: Translator::get('not_found.title'),
    smDescription: Translator::get('not_found.description'),
    smImage: '/_assets/images/Logo_PFAS.webp',
    smUrl: '/',
    languageCsrfToken: $languageCsrfToken ?? '',
    currentPath: $currentPath ?? '/'
);