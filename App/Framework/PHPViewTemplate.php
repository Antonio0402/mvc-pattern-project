<?php

namespace App\Framework;

class PHPViewTemplate implements TemplateViewerInterface
{
    public function render(string $template, array $args = []): string
    {
        extract($args, EXTR_SKIP);

        ob_start();
        require VIEWS_PATH . "{$template}";
        return (string) ob_get_clean();
    }
}
