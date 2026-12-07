<?php

namespace App\Framework;

use RuntimeException;

class MVCViewTemplate implements TemplateViewerInterface
{
    public function render(string $template, array $args = []): string
    {
        $code = $this->readTemplate($template);

        if (preg_match('/^\s*{%\s*extends\s+[\'"](?<template>[^\'"]+)[\'"]\s*%}/', $code, $matches)) {
            $base = $this->readTemplate($matches['template']);
            $blocks = $this->getBlocks($code);
            $code = $this->applyYields($base, $blocks);
        }

        $code = $this->includeFiles($code);
        $code = $this->replaceVariables($code);
        $code = $this->replacePHP($code);

        extract($args, EXTR_SKIP);

        ob_start();
        try {
            eval('?>' . $code);
            return (string) ob_get_clean();
        } catch (\Throwable $e) {
            ob_end_clean();
            throw $e;
        }
    }

    private function readTemplate(string $template): string
    {
        $path = VIEWS_PATH . $template;
        $contents = is_file($path) ? file_get_contents($path) : false;
        if ($contents === false) {
            throw new RuntimeException("Template not found: {$template}");
        }

        return $contents;
    }

    private function replaceVariables(string $code): string
    {
        return (string) preg_replace(
            '/\{\{\s*(.+?)\s*\}\}/',
            '<?= htmlspecialchars((string) ($1), ENT_QUOTES, "UTF-8") ?>',
            $code
        );
    }

    private function replacePHP(string $code): string
    {
        return (string) preg_replace('/\{%\s*(.+?)\s*%\}/', '<?php $1 ?>', $code);
    }

    private function getBlocks(string $code): array
    {
        $blocks = [];
        preg_match_all('/{%\s*block\s+(?<name>\w+)\s*%}(?<content>.*?){%\s*endblock\s*%}/s', $code, $matches, PREG_SET_ORDER);

        foreach ($matches as $match) {
            $blocks[$match['name']] = $match['content'];
        }

        return $blocks;
    }

    private function applyYields(string $code, array $blocks): string
    {
        return (string) preg_replace_callback(
            '/{%\s*yield\s+(?<name>\w+)\s*%}/',
            fn(array $match): string => $blocks[$match['name']] ?? '',
            $code
        );
    }

    private function includeFiles(string $code): string
    {
        return (string) preg_replace_callback(
            '/{%\s*include\s+[\'"](?<template>[^\'"]+)[\'"]\s*;?\s*%}/',
            fn(array $match): string => $this->includeFiles($this->readTemplate($match['template'])),
            $code
        );
    }
}
