<?php

use App\View\Component\Alert;
use App\View\Component\Button;
use App\View\Component\Form;
use App\View\Component\Input;
use App\View\Component\Layout;
use App\View\Component\Paragraph;
use App\View\Component\Link;
use App\Core\Translator;

$enfants = [
    new Alert($erreurs ?? []),
    new Paragraph([
        Translator::get('reset.verify.instructions')
    ]),
    new Form('/reset-password-verify', [
        new Input('code', Translator::get('reset.verify.code'), 'text'),
        new Button(Translator::get('reset.verify.submit')),
    ]),
    new Paragraph([
        new Link('/forgot-password', Translator::get('reset.verify.resend'))
    ])
];

echo new Layout(
    title: Translator::get('reset.verify.title'),
    description: Translator::get('reset.verify.description'),
    enfants: $enfants,
    utilisateurs: $utilisateurs ?? null,
    smTitle: Translator::get('reset.verify.title'),
    smDescription: Translator::get('reset.verify.description'),
    smImage: '/_assets/images/Logo_PFAS.webp',
    smUrl: '/reset-password-verify',
    languageCsrfToken: $languageCsrfToken ?? '',
    currentPath: $currentPath ?? '/'
);