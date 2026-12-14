<?php
$racine = dirname(__DIR__);                    // on est dans public/, le projet est un cran au-dessus

require $racine . '/autoload.php';
session_start();                               // une seule fois, pour tout le site

use App\Controller\AuthController;
use App\Controller\ContactController;
use App\Controller\HomeController;
use App\Controller\LegalNoticeController;
use App\Controller\SiteMapController;
use App\Controller\ForgotPasswordController;
use App\Controller\ResetPasswordController;
use App\Controller\MapController;
use App\Controller\LanguageController;
use App\Core\Database;
use App\Core\Env;
use App\Core\Request;
use App\Core\Router;
use App\Core\View;
use App\Core\Translator;
use App\Model\UserRepository;

Env::charger($racine . '/.env');

Translator::setLocale(is_string($_SESSION['language'] ?? null) ? $_SESSION['language'] : 'fr');
$_SESSION['language'] = Translator::locale();

$languageCsrfToken = $_SESSION['language_csrf_token'] ?? null;
if (!is_string($languageCsrfToken) || !preg_match('/\A[a-f0-9]{64}\z/', $languageCsrfToken)) {
    $languageCsrfToken = bin2hex(random_bytes(32));
    $_SESSION['language_csrf_token'] = $languageCsrfToken;
}

$pdo = Database::connexion($racine);

$repository = new UserRepository($pdo);

$view = new View($racine . '/src/View/Page', [
    'utilisateurs' => $_SESSION['utilisateur'] ?? null,
    'languageCsrfToken' => $languageCsrfToken,
    'currentPath' => $_SERVER['REQUEST_URI'] ?? '/',
]);

$fabriques = [
    HomeController::class => fn() => new HomeController($view),
    AuthController::class => fn() => new AuthController($repository, $view),
    ContactController::class => fn() => new ContactController($view),
    LegalNoticeController::class => fn() => new LegalNoticeController($view),
    SiteMapController::class => fn() => new SiteMapController($view),
    ForgotPasswordController::class => fn() => new ForgotPasswordController(
        $repository,
        $pdo,
        $view
    ),
    ResetPasswordController::class => fn() => new ResetPasswordController(
        $repository,
        $pdo,
        $view
    ),
    MapController::class => fn() => new MapController(),
    LanguageController::class => fn() => new LanguageController(),
];

$request = Request::fromGlobals();

$routes = require $racine . '/config/routes.php';

$router = new Router($routes, $fabriques, $view);
$router->dispatch($request)->send();