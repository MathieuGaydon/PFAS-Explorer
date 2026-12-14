<?php

use App\View\Component\Alert;
use App\View\Component\Button;
use App\View\Component\Form;
use App\View\Component\Input;
use App\View\Component\Layout;
use App\View\Component\Link;
use App\View\Component\Paragraph;
use App\Core\Translator;

$messageSucces = $_SESSION['message_succes'] ?? null;
unset($_SESSION['message_succes']);

$enfants = [];

if ($messageSucces !== null) {
    $enfants[] = new Alert([$messageSucces], 'success');
}
$enfants[] = new Alert($erreur === null ? [] : [$erreur]);

$enfants[] = new Form('/login', [
    new Input('email', Translator::get('login.email'), 'email', $email ?? ''),
    new Input('password', Translator::get('login.password'), 'password'),
    new Button(Translator::get('login.submit')),
    new Paragraph([
        new Link('/forgot-password', Translator::get('login.forgot_password'))
    ], 'forgot-password-link'),
]);

$enfants[] = new Paragraph([
    Translator::get('login.no_account'),
    new Link('/register', Translator::get('login.register')),
    Translator::get('home.period')
]);

echo new Layout(
    title: Translator::get('login.title'),
    description: Translator::get('login.description'),
    enfants: $enfants,
    utilisateurs: $utilisateurs ?? null,
    smTitle: Translator::get('login.title'),
    smDescription: Translator::get('login.description'),
    smImage: '/_assets/images/Logo_PFAS.webp',
    smUrl: '/login',
    languageCsrfToken: $languageCsrfToken ?? '',
    currentPath: $currentPath ?? '/'
);