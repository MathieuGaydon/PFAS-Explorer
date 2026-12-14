<?php

use App\View\Component\Alert;
use App\View\Component\Button;
use App\View\Component\Form;
use App\View\Component\Input;
use App\View\Component\Layout;
use App\View\Component\Paragraph;
use App\Core\Translator;

$enfants = [
    new Alert($erreurs ?? []),
    new Paragraph([
        Translator::get('reset.new.instructions')
    ]),
    new Form('/reset-password', [
        new Input('password', Translator::get('reset.new.password'), 'password'),
        new Input('confirmation', Translator::get('reset.new.confirm_password'), 'password'),
        new Button(Translator::get('reset.new.submit')),
    ]),
];

echo new Layout(
    title: Translator::get('reset.new.title'),
    description: Translator::get('reset.new.description'),
    enfants: $enfants,
    utilisateurs: $utilisateurs ?? null,
    smTitle: Translator::get('reset.new.title'),
    smDescription: Translator::get('reset.new.description'),
    smImage: '/_assets/images/Logo_PFAS.webp',
    smUrl: '/reset-password',
    languageCsrfToken: $languageCsrfToken ?? '',
    currentPath: $currentPath ?? '/'
);