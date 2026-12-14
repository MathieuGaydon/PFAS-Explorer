<?php

use App\View\Component\Layout;
use App\View\Component\LegalNotice;
use App\Core\Translator;

echo new Layout(
    title: Translator::get('legal.title'),
    description: Translator::get('legal.description'),
    enfants: [
        new LegalNotice()
    ],
    utilisateurs: $utilisateurs ?? null,
    smTitle: Translator::get('legal.title'),
    smDescription: Translator::get('legal.description'),
    smImage: '/_assets/images/Logo_PFAS.webp',
    smUrl: '/legalnotice',
    languageCsrfToken: $languageCsrfToken ?? '',
    currentPath: $currentPath ?? '/'
);