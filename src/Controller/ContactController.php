<?php

namespace App\Controller;

use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Core\Translator;

final class ContactController
{
    private const CONTACT_EMAIL = 'project.sae708@gmail.com';

    public function __construct(private readonly View $view)
    {
    }

    public function form(Request $request): Response
    {
        $messageSucces = $_SESSION['contact_message'] ?? null;
        unset($_SESSION['contact_message']);
        $csrfToken = $this->csrfToken($request);

        return $this->view->render('contact', [
            'erreurs' => [],
            'messageSucces' => $messageSucces,
            'nom' => '',
            'email' => '',
            'sujet' => '',
            'message' => '',
            'csrfToken' => $csrfToken,
            'utilisateurs' => $request->session('utilisateur'),
        ]);
    }

    public function send(Request $request): Response
    {
        $csrfToken = $this->csrfToken($request);

        if (!hash_equals($csrfToken, $this->postString($request, 'csrf_token'))) {
            $csrfToken = bin2hex(random_bytes(32));
            $request->setSession('contact_csrf_token', $csrfToken);

            return $this->renderForm(
                $request,
                [Translator::get('contact.csrf_expired')],
                $this->postString($request, 'nom'),
                $this->postString($request, 'email'),
                $this->postString($request, 'sujet'),
                $this->postString($request, 'message'),
                $csrfToken,
                403
            );
        }

        $nom = $this->postString($request, 'nom');
        $email = $this->postString($request, 'email');
        $sujet = $this->postString($request, 'sujet');
        $message = $this->postString($request, 'message');
        $erreurs = [];

        if ($nom === '' || $this->length($nom) > 120) {
            $erreurs[] = Translator::get('contact.name_invalid');
        }

        if ($this->length($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = Translator::get('contact.email_invalid');
        }

        if ($sujet === '' || $this->length($sujet) > 150) {
            $erreurs[] = Translator::get('contact.subject_invalid');
        }

        if ($message === '' || $this->length($message) > 10000) {
            $erreurs[] = Translator::get('contact.message_invalid');
        }

        if ($erreurs !== []) {
            return $this->renderForm($request, $erreurs, $nom, $email, $sujet, $message, $csrfToken);
        }

        if (!$this->sendMail($nom, $email, $sujet, $message)) {
            return $this->renderForm(
                $request,
                [Translator::get('contact.send_failed')],
                $nom,
                $email,
                $sujet,
                $message,
                $csrfToken
            );
        }

        $_SESSION['contact_message'] = Translator::get('contact.sent');
        $request->setSession('contact_csrf_token', bin2hex(random_bytes(32)));

        return Response::redirect('/contact');
    }

    private function renderForm(
        Request $request,
        array $erreurs,
        string $nom,
        string $email,
        string $sujet,
        string $message,
        string $csrfToken,
        int $status = 422
    ): Response {
        return $this->view->render('contact', [
            'erreurs' => $erreurs,
            'messageSucces' => null,
            'nom' => $nom,
            'email' => $email,
            'sujet' => $sujet,
            'message' => $message,
            'csrfToken' => $csrfToken,
            'utilisateurs' => $request->session('utilisateur'),
        ], $status);
    }

    private function postString(Request $request, string $key): string
    {
        $value = $request->post($key, '');

        return is_string($value) ? trim($value) : '';
    }

    private function length(string $value): int
    {
        $length = preg_match_all('/./us', $value);

        return $length === false ? PHP_INT_MAX : $length;
    }

    private function csrfToken(Request $request): string
    {
        $token = $request->session('contact_csrf_token');

        if (!is_string($token) || !preg_match('/\A[a-f0-9]{64}\z/', $token)) {
            $token = bin2hex(random_bytes(32));
            $request->setSession('contact_csrf_token', $token);
        }

        return $token;
    }

    private function sendMail(string $nom, string $email, string $sujet, string $message): bool
    {
        $subject = Translator::get('contact.mail_subject');
        $body = Translator::get('contact.mail_name') . ": {$nom}\n"
            . Translator::get('contact.mail_email') . ": {$email}\n"
            . Translator::get('contact.mail_subject_label') . ": {$sujet}\n\n{$message}";
        $headers = "From: PFAS-Explorer <no-reply@pfas-explorer.alwaysdata.net>\r\n";
        $headers .= "Reply-To: {$email}\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8";

        return mail(self::CONTACT_EMAIL, $subject, $body, $headers);
    }
}