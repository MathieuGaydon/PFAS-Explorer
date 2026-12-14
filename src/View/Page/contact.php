<?php

use App\View\Component\Alert;
use App\View\Component\ContactForm;
use App\View\Component\Layout;
use App\Core\Translator;

$enfants = [new Alert($erreurs ?? [])];

if (($messageSucces ?? null) !== null) {
    $enfants[] = new Alert([$messageSucces], 'success');
}

$enfants[] = new ContactForm(
    $nom ?? '',
    $email ?? '',
    $sujet ?? '',
    $message ?? '',
    $csrfToken ?? ''
);

echo new Layout(
    title: Translator::get('contact.title'),
    description: Translator::get('contact.description'),
    enfants: $enfants,
    utilisateurs: $utilisateurs ?? null,
    smTitle: Translator::get('contact.title'),
    smDescription: Translator::get('contact.description'),
    smImage: '/_assets/images/Logo_PFAS.webp',
    smUrl: '/contact',
    languageCsrfToken: $languageCsrfToken ?? '',
    currentPath: $currentPath ?? '/'
);