<?php
use App\Core\Translator;
use App\View\Component\Layout;
use App\View\Component\ForgotPassword;

echo new Layout(
    title: Translator::get('forgot.title'),
    description: Translator::get('forgot.description'),
    smTitle: Translator::get('forgot.title'),
    smDescription: Translator::get('forgot.description'),
    smImage: '/_assets/images/Logo_PFAS.webp',
    smUrl: '/forgot-password',
    utilisateurs: $utilisateurs ?? null,
    enfants: [
        new ForgotPassword($erreurs ?? [], $email ?? '')
    ],
    languageCsrfToken: $languageCsrfToken ?? '',
    currentPath: $currentPath ?? '/'
);