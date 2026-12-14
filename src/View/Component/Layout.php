<?php

namespace App\View\Component;

use App\Core\Env;
use App\Core\Translator;

final class Layout extends Component
{
    public function __construct(
        private readonly string $title,
        private readonly string $description,
        private readonly array $enfants,
        private readonly ?array $utilisateurs,
        private readonly ?string $smTitle = null,
        private readonly ?string $smDescription = null,
        private readonly ?string $smImage = null,
        private readonly ?string $smUrl = null,
        private readonly string $languageCsrfToken = '',
        private readonly string $currentPath = '/'
    ) {
    }

    public function render(): string
    {
        $title = $this->e($this->title);
        $description = $this->e($this->description);
        $smTitle = $this->e($this->smTitle ?? '');
        $smDescription = $this->e($this->smDescription ?? '');
        $locale = Translator::locale();
        $languageCsrfToken = $this->e($this->languageCsrfToken);
        $currentPath = $this->e($this->currentPath);
        $frenchSelected = $locale === 'fr' ? ' selected' : '';
        $englishSelected = $locale === 'en' ? ' selected' : '';
        $siteUrl = rtrim(Env::get('APP_URL') ?: 'https://pfas-explorer.alwaysdata.net', '/');
        $smImage = $this->smImage === null ? '' : $this->e($siteUrl . '/' . ltrim($this->smImage, '/'));
        $smUrl = $this->smUrl === null ? '' : $this->e($siteUrl . '/' . ltrim($this->smUrl, '/'));

        $nav = $this->renderAll(
            $this->utilisateurs === null
                ? [
                    new Link('/', Translator::get('navigation.home'), 'inside'),
                    new Link('/contact', Translator::get('navigation.contact'), 'inside'),
                    new Link('/login', Translator::get('navigation.login'), 'inside'),
                    new Link('/register', Translator::get('navigation.register'), 'inside'),
                ]
                : [
                    new Link('/', Translator::get('navigation.home'), 'inside'),
                    new Link('/contact', Translator::get('navigation.contact'), 'inside'),
                    new LogoutForm(),
                ]
        );
        $contenu = $this->renderAll($this->enfants);

        return <<<HTML
        <!DOCTYPE html>
        <html lang="{$locale}">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <meta name="description" content="{$description}">
            <title>{$title}</title>
            <link rel="stylesheet" href="/_assets/styles/style.css">
            <link rel="stylesheet" href="/_assets/styles/register.css">
            <link rel="stylesheet" href="/_assets/styles/login.css">
            <link rel="stylesheet" href="/_assets/styles/legalnotice.css">
            <link rel="stylesheet" href="/_assets/styles/sitemap.css">
            <link rel="stylesheet" href="/_assets/styles/contact.css">
            <link rel="stylesheet" href="/_assets/styles/homepage.css">
            <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
            <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css"/>
            <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css"/>
            <link rel="stylesheet" href="/_assets/styles/map.css"/>
            <!-- Meta pour l'affichage réseaux sociaux -->
            <meta property="og:title" content="{$smTitle}">
            <meta property="og:description" content="{$smDescription}">
            <meta property="og:image" content="{$smImage}">
            <meta property="og:url" content="{$smUrl}">
            <link rel="icon" href="/favicon.ico" type="image/x-icon">
            <!-- Import Font Inter, Noto Serif & Quicksand -->
            <link rel="preconnect" href="https://fonts.googleapis.com">
            <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
            <link
                href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Noto+Serif:ital,wght@0,100..900;1,100..900&family=Quicksand:wght@300..700&display=swap"
                rel="stylesheet"
            >
        </head>
        <body id="top">
            <header class="header">
                <div class="header-brand">
                    <a href="/" class="btn-accueil">PFAS-EXPLORER</a>
                </div>
                <!-- Menu -->
                <nav id="buttonnav" aria-label="{$this->e(Translator::get('navigation.main'))}">
                    {$nav}
                    <form action="/language" method="post" class="language-form">
                        <input type="hidden" name="csrf_token" value="{$languageCsrfToken}">
                        <input type="hidden" name="return_to" value="{$currentPath}">
                        <label for="site-language" class="visually-hidden">{$this->e(Translator::get('language.label'))}</label>
                        <select id="site-language" name="locale">
                            <option value="fr"{$frenchSelected}>{$this->e(Translator::get('language.french'))}</option>
                            <option value="en"{$englishSelected}>{$this->e(Translator::get('language.english'))}</option>
                        </select>
                        <button type="submit">{$this->e(Translator::get('language.change'))}</button>
                    </form>
                </nav>
            </header>
        
        <main>
            {$contenu}
        </main>
        
        <footer>
            <div class="footer-container">
                <div class="footer-description">
                    <h3 class="title-footer">PFAS-EXPLORER</h3>
                    <p>
                        {$this->e(Translator::get('footer.description'))}
                    </p>
                </div>
                <div class="footer-nav-col">
                    <h4 class="footer-subtitle">{$this->e(Translator::get('footer.navigation'))}</h4>
                    <div class="footer-hyperlinks">
                        <a href="/" class="footer-link">{$this->e(Translator::get('navigation.home'))}</a>
                        <a href="/contact" class="footer-link">{$this->e(Translator::get('navigation.contact'))}</a>
                        <a href="/legalnotice" class="footer-link">{$this->e(Translator::get('footer.legal_notice'))}</a>
                        <a href="/sitemap" class="footer-link">{$this->e(Translator::get('footer.sitemap'))}</a>
                    </div>
                </div>
                <div class="footer-meta-col">
                    <p class="footer-copy">© 2026 - {$this->e(Translator::get('footer.rights'))}</p>
                    <a href="#top" class="footer-link return-top" title="{$this->e(Translator::get('footer.back_to_top'))}" aria-label="{$this->e(Translator::get('footer.back_to_top'))}">↑</a>
                </div>
            </div>
        </footer>
        </body>
        </html>
        HTML;
    }
}