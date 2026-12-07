<?php

namespace App\Framework;

use App\Framework\Request;
use App\Framework\TemplateViewerInterface;

abstract class Controller
{
    protected Request $request;
    protected TemplateViewerInterface $view;
    protected Response $response;

    public function setRequest(Request $request): void
    {
        $this->request = $request;
    }

    public function setView(TemplateViewerInterface $view): void
    {
        $this->view = $view;
    }

    public function setResponse(Response $response): void
    {
        $this->response = $response;
    }

    protected function view(string $template, array $args = []): Response
    {
        return $this->response->setBody($this->view->render($template, $args));
    }

    protected function redirect(string $url, int $status = 302): Response
    {
        return $this->response->redirect($url, $status);
    }
}
