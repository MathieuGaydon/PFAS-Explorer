<?php

use App\View\Component\Alert;
use App\View\Component\Button;
use App\View\Component\Form;
use App\View\Component\Input;
use App\View\Component\Layout;
use App\View\Component\Link;
use App\View\Component\Paragraph;
use App\Core\Translator;

if ($succes ?? false) {
    $enfants = [
        new Alert([Translator::get('register.success')], 'success'),
        new Paragraph([
            new Link('/login', Translator::get('register.login_now')),
            Translator::get('home.period')
        ])
    ];
} else {
    $enfants = [
        new Alert($erreurs ?? []),
        new Form('/register', [
            new Input('email', Translator::get('register.email'), 'email', $email ?? ''),
            new Input('password', Translator::get('register.password'), 'password', $password ?? ''),
            new Input('confirmation', Translator::get('register.confirm_password'), 'password'),
            new Button(Translator::get('register.submit'))
        ]),
        new Paragraph([
            Translator::get('register.have_account'),
            new Link('/login', Translator::get('home.login')),
            Translator::get('home.period')
        ])
    ];
}

echo new Layout(
    title: Translator::get('register.title'),
    description: Translator::get('register.description'),
    enfants: $enfants,
    utilisateurs: $utilisateurs ?? null,
    smTitle: Translator::get('register.title'),
    smDescription: Translator::get('register.description'),
    smImage: '/_assets/images/Logo_PFAS.webp',
    smUrl: '/register',
    languageCsrfToken: $languageCsrfToken ?? '',
    currentPath: $currentPath ?? '/'
);