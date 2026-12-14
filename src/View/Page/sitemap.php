<?php

use App\View\Component\Layout;
use App\View\Component\SiteMap;
use App\Core\Translator;

echo new Layout(
    title: Translator::get('sitemap.title'),
    description: Translator::get('sitemap.description'),
    enfants: [
        new SiteMap()
    ],
    utilisateurs: $utilisateurs ?? null,
    smTitle: Translator::get('sitemap.title'),
    smDescription: Translator::get('sitemap.description'),
    smImage: '/_assets/images/Logo_PFAS.webp',
    smUrl: '/sitemap',
    languageCsrfToken: $languageCsrfToken ?? '',
    currentPath: $currentPath ?? '/'
);