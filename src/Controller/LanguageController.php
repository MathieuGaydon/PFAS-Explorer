<?php

namespace App\Controller;

use App\Core\Request;
use App\Core\Response;
use App\Core\Translator;

final class LanguageController
{
    public function change(Request $request): Response
    {
        $sessionToken = $request->session('language_csrf_token');
        $submittedToken = $request->post('csrf_token');

        if (!is_string($sessionToken)
            || !is_string($submittedToken)
            || !hash_equals($sessionToken, $submittedToken)
        ) {
            return new Response(403, Translator::get('language.invalid_csrf'));
        }

        $locale = $request->post('locale');

        if (is_string($locale) && in_array($locale, ['fr', 'en'], true)) {
            Translator::setLocale($locale);
            $request->setSession('language', Translator::locale());
        }

        $request->setSession('language_csrf_token', bin2hex(random_bytes(32)));

        return Response::redirect($this->safeReturnPath($request->post('return_to')));
    }

    private function safeReturnPath(mixed $returnPath): string
    {
        if (!is_string($returnPath)
            || !str_starts_with($returnPath, '/')
            || str_starts_with($returnPath, '//')
            || str_contains($returnPath, '\\')
            || preg_match('/[\r\n]/', $returnPath)
        ) {
            return '/';
        }

        $parts = parse_url($returnPath);

        return is_array($parts) && !isset($parts['host']) ? $returnPath : '/';
    }
}