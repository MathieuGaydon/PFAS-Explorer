<?php

use App\View\Component\Layout;
use App\View\Component\Link;
use App\View\Component\MapView;
use App\View\Component\Paragraph;
use App\View\Component\Strong;
use App\Core\Translator;

$enfants = [];

if ($utilisateurs === null) {
    $enfants[] = new Paragraph([
        Translator::get('home.welcome_prefix'),
        new Strong('PFAS-Explorer'),
        Translator::get('home.welcome_suffix')
    ]);

    $enfants[] = new Paragraph([
        Translator::get('home.not_signed_in'),
        new Link('/login', Translator::get('home.login')),
        Translator::get('home.or'),
        new Link('/register', Translator::get('home.create_account')),
        Translator::get('home.period')
    ]);
} else {
    $enfants[] = new Paragraph([
        Translator::get('home.greeting_prefix'),
        new Strong($utilisateurs['email'] ?? ''),
        Translator::get('home.greeting_suffix')
    ]);
}

$enfants[] = new MapView();

echo new Layout(
    title: Translator::get('home.title'),
    description: Translator::get('home.description'),
    enfants: $enfants,
    utilisateurs: $utilisateurs,
    smTitle: Translator::get('home.title'),
    smDescription: Translator::get('home.description'),
    smImage: '/_assets/images/Logo_PFAS.webp',
    smUrl: '/',
    languageCsrfToken: $languageCsrfToken ?? '',
    currentPath: $currentPath ?? '/'
);