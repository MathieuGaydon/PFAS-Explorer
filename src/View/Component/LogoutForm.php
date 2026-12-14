<?php

namespace App\View\Component;

use App\Core\Translator;

final class LogoutForm extends Component
{
    public function render(): string
    {
        $label = $this->e(Translator::get('navigation.logout'));

        return <<<HTML
        <form action="/logout" method="post" class="logout-form">
            <button type="submit" class="inside logout-button">{$label}</button>
        </form>
        HTML;
    }
}