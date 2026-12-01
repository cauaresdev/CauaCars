<?php

namespace App\Controllers;

use App\Models\ProdutoModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ProdutoController extends BaseController
{
    protected ProdutoModel $produtoModel;

    public function __construct()
    {
        $this->produtoModel = new ProdutoModel();
    }

    /**
     * Exibe a página principal de catálogo da loja com filtros opcionais.
     */
    public function index(): string
    {
        $categoria = $this->request->getGet('categoria');
        $marca     = $this->request->getGet('marca');
        $busca     = $this->request->getGet('busca');

        $categoria = is_string($categoria) ? trim($categoria) : null;
        $marca     = is_string($marca) ? trim($marca) : null;
        $busca     = is_string($busca) ? trim($busca) : null;

        $produtos = $this->produtoModel->listarProdutos($categoria, $marca, $busca);

        $data = [
            'produtos'      => $produtos,
            'categorias'    => $this->produtoModel->listarCategorias(),
            'marcas'        => $this->produtoModel->listarMarcas(),
            'totalProdutos' => count($produtos),
            'filtros'       => [
                'categoria' => $categoria ?? '',
                'marca'     => $marca ?? '',
                'busca'     => $busca ?? '',
            ],
        ];

        return view('catalogo', $data);
    }

    /**
     * Exibe os detalhes de um veículo específico do catálogo.
     */
    public function detalhes(int $id): string
    {
        $produto = $this->produtoModel->find($id);

        if ($produto === null) {
            throw PageNotFoundException::forPageNotFound('Veículo não encontrado no catálogo.');
        }

        $relacionados = $this->produtoModel
            ->where('categoria', $produto['categoria'])
            ->where('id !=', $id)
            ->orderBy('id', 'ASC')
            ->findAll(3);

        return view('detalhes', [
            'produto'      => $produto,
            'relacionados' => $relacionados,
        ]);
    }
}
