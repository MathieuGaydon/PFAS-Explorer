<?php

namespace App\View\Component;

use App\Core\Translator;

final class SiteMap extends Component
{
    public function render(): string
    {
        $heading = htmlspecialchars(Translator::get('sitemap.heading'), ENT_QUOTES);
        $home = htmlspecialchars(Translator::get('sitemap.home'), ENT_QUOTES);
        $register = htmlspecialchars(Translator::get('sitemap.register'), ENT_QUOTES);
        $login = htmlspecialchars(Translator::get('sitemap.login'), ENT_QUOTES);
        $contact = htmlspecialchars(Translator::get('navigation.contact'), ENT_QUOTES);
        $legalNotice = htmlspecialchars(Translator::get('footer.legal_notice'), ENT_QUOTES);

        return <<<HTML
        <div class="sitemap">
            <h2>{$heading}</h2>
            <ul>
                <li><a href="/" class="sitemap-link">{$home}</a></li>
                <li><a href="/register" class="sitemap-link">{$register}</a></li>
                <li><a href="/login" class="sitemap-link">{$login}</a></li>
                <li><a href="/contact" class="sitemap-link">{$contact}</a></li>
                <li><a href="/legalnotice" class="sitemap-link">{$legalNotice}</a></li>
                <li><a href="/sitemap" class="sitemap-link">{$heading}</a></li>
            </ul>
        </div>
        HTML;
    }
}