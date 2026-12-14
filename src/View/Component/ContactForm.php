<?php

namespace App\View\Component;

use App\Core\Translator;

final class ContactForm extends Component
{
    public function __construct(
        private readonly string $nom,
        private readonly string $email,
        private readonly string $sujet,
        private readonly string $message,
        private readonly string $csrfToken
    ) {
    }

    public function render(): string
    {
        $nom = $this->e($this->nom);
        $email = $this->e($this->email);
        $sujet = $this->e($this->sujet);
        $message = $this->e($this->message);
        $csrfToken = $this->e($this->csrfToken);
        $heading = $this->e(Translator::get('contact.heading'));
        $intro = $this->e(Translator::get('contact.intro'));
        $alternative = $this->e(Translator::get('contact.alternative'));
        $nameLabel = $this->e(Translator::get('contact.name'));
        $emailLabel = $this->e(Translator::get('contact.email'));
        $subjectLabel = $this->e(Translator::get('contact.subject'));
        $messageLabel = $this->e(Translator::get('contact.message'));
        $submitLabel = $this->e(Translator::get('contact.submit'));

        return <<<HTML
        <section class="contact-page">
            <h2>{$heading}</h2>
            <p class="contact-intro">{$intro}</p>
            <p class="contact-address">{$alternative}<a href="mailto:project.sae708@gmail.com">project.sae708@gmail.com</a>.</p>
            <form method="post" action="/contact" class="auth-form contact-form">
                <input type="hidden" name="csrf_token" value="{$csrfToken}">
                <div class="form-group">
                    <label for="nom">{$nameLabel}</label>
                    <input type="text" id="nom" name="nom" value="{$nom}" maxlength="120" autocomplete="name" required>
                </div>
                <div class="form-group">
                    <label for="email">{$emailLabel}</label>
                    <input type="email" id="email" name="email" value="{$email}" maxlength="254" autocomplete="email" required>
                </div>
                <div class="form-group">
                    <label for="sujet">{$subjectLabel}</label>
                    <input type="text" id="sujet" name="sujet" value="{$sujet}" maxlength="150" required>
                </div>
                <div class="form-group">
                    <label for="message">{$messageLabel}</label>
                    <textarea id="message" name="message" maxlength="10000" rows="7" required>{$message}</textarea>
                </div>
                <button type="submit" class="btn-submit">{$submitLabel}</button>
            </form>
        </section>
        HTML;
    }
}