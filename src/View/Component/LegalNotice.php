<?php

namespace App\View\Component;

use App\Core\Translator;

final class LegalNotice extends Component
{
    public function render(): string
    {
        $translations = [
            'legal.heading',
            'legal.publishers',
            'legal.contact',
            'legal.hosting',
            'legal.personal_data',
            'legal.data_responsibility',
            'legal.data_collected',
            'legal.data_necessary',
            'legal.data_sharing',
            'legal.gdpr_intro',
            'legal.access',
            'legal.rectification',
            'legal.erasure',
            'legal.objection',
        ];
        $text = [];

        foreach ($translations as $key) {
            $text[$key] = htmlspecialchars(Translator::get($key), ENT_QUOTES);
        }

        return <<<HTML
        <div class="legal_notice">
            <h2>{$text['legal.heading']}</h2>
            <h3>{$text['legal.publishers']}</h3>
            <ul>
                <li>BAYEUX Tristan</li>
                <li>CHARDONNET Kyle</li>
                <li>GAYDON Mathieu</li>
                <li>LIU Wanfu</li>
            </ul>
            <p>{$text['legal.contact']}</p>
            <h3>{$text['legal.hosting']}</h3>
            <ul>
                <li>Alwaysdata (https://www.alwaysdata.fr)</li>
                <li>SARL au capital de 200 000 €</li>
                <li>492 893 490 R.C.S. Paris</li>
                <li>Code APE 6311Z</li>
                <li>N° TVA : FR66492893490</li>
                <li>Siège social : 91 RUE DU FAUBOURG SAINT-HONORE - 75008 PARIS - France</li>
            </ul>
            <h3>{$text['legal.personal_data']}</h3>
            <ul>
                <li>{$text['legal.data_responsibility']}</li>
                <li>{$text['legal.data_collected']}</li>
                <li>{$text['legal.data_necessary']}</li>
                <li>{$text['legal.data_sharing']}</li>
            </ul>
            <p>{$text['legal.gdpr_intro']}</p>
            <ul>
                <li>{$text['legal.access']}</li>
                <li>{$text['legal.rectification']}</li>
                <li>{$text['legal.erasure']}</li>
                <li>{$text['legal.objection']}</li>
            </ul>
        </div>
        HTML;
    }
}