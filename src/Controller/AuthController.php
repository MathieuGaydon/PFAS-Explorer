<?php

namespace App\Controller;

use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Core\Translator;
use App\Model\UserRepository;

class AuthController
{
    public function __construct(private readonly UserRepository $repository, private readonly View $view)
    {
    }

    public function loginForm(Request $request): Response
    {
        if ($request->session('utilisateur') !== null) {
            return Response::redirect('/');
        }

        return $this->view->render('login', [
            'erreur' => null,
            'email' => '',
            'utilisateurs' => $request->session('utilisateur'),
        ]);
    }

    public function login(Request $request): Response
    {
        if ($request->session('utilisateur') !== null) {
            return Response::redirect('/');
        }

        $email = trim((string)$request->post('email', ''));
        $password = (string)$request->post('password', '');

        $utilisateur = $this->repository->findByEmail($email);

        if ($utilisateur !== null && $utilisateur->verifierMotDePasse($password)) {
            session_regenerate_id(true);
            $request->setSession('utilisateur', ['id' => $utilisateur->id, 'email' => $utilisateur->email]);

            return Response::redirect('/');
        }

        return $this->view->render('login', [
            'erreur' => Translator::get('login.invalid_credentials'),
            'email' => $email,
            'utilisateurs' => $request->session('utilisateur'),
        ]);
    }

    public function registerForm(Request $request): Response
    {
        return $this->view->render('register', [
            'erreurs' => [],
            'succes' => false,
            'email' => '',
            'utilisateurs' => $request->session('utilisateur'),
        ]);
    }

    public function register(Request $request): Response
    {
        $erreurs = [];
        $succes = false;

        $email = trim((string)$request->post('email', ''));
        $password = (string)$request->post('password', '');
        $confirmation = (string)$request->post('confirmation', '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = Translator::get('register.invalid_email');
        }

        if (strlen($password) < 8) {
            $erreurs[] = Translator::get('register.short_password');
        }

        if ($password !== $confirmation) {
            $erreurs[] = Translator::get('register.password_mismatch');
        }

        if (empty($erreurs)) {
            if ($this->repository->findByEmail($email)) {
                $erreurs[] = Translator::get('register.email_exists');
            }
        }

        if (empty($erreurs)) {
            $this->repository->create($email, $password);
            $succes = true;
        }

        return $this->view->render('register', [
            'erreurs' => $erreurs,
            'succes' => $succes,
            'email' => $email,
            'utilisateurs' => $request->session('utilisateur'),
        ]);
    }

    public function logout(Request $request): Response
    {
        $request->detruireSession();

        return Response::redirect('/');
    }
}