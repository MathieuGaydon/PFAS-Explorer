<?php

namespace App\View\Component;

use App\Core\Translator;

final class ForgotPassword extends Component
{
    public function __construct(
        private readonly array $erreurs,
        private readonly string $email
    ) {
    }

    public function render(): string
    {
        return $this->renderAll([
            new Alert($this->erreurs),
            new Paragraph([
                Translator::get('forgot.instructions')
            ]),
            new Form('/forgot-password', [
                new Input('email', Translator::get('forgot.email'), 'email', $this->email),
                new Button(Translator::get('forgot.submit')),
            ]),
            new Paragraph([
                Translator::get('forgot.remembered'),
                new Link('/login', Translator::get('forgot.back_to_login')),
                Translator::get('home.period')
            ]),
        ]);
    }
}