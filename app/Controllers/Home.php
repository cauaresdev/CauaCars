<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $controller = new ProdutoController();
        $controller->initController($this->request, $this->response, $this->logger);

        return $controller->index();
    }

    public function equipe(): string
    {
        return view('equipe');
    }

    public function abrirPage2(): string
    {
        return view('equipe');
    }

    public function abrirPage3(): string
    {
        return view('equipe');
    }
}
