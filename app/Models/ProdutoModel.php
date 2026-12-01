<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdutoModel extends Model
{
    protected $table            = 'produtos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'nome',
        'descricao',
        'preco',
        'categoria',
        'marca',
        'ano',
        'km',
        'combustivel',
        'cambio',
        'cor',
        'destaque',
        'imagem',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    /**
     * Lista produtos com filtros opcionais por categoria, marca e termo de busca.
     *
     * @return array<int, array<string, mixed>>
     */
    public function listarProdutos(?string $categoria = null, ?string $marca = null, ?string $busca = null): array
    {
        $builder = $this->builder();

        if ($categoria !== null && $categoria !== '') {
            $builder->where('categoria', $categoria);
        }

        if ($marca !== null && $marca !== '') {
            $builder->where('marca', $marca);
        }

        if ($busca !== null && trim($busca) !== '') {
            $termo = trim($busca);
            $builder->groupStart()
                ->like('nome', $termo)
                ->orLike('descricao', $termo)
                ->orLike('marca', $termo)
                ->orLike('categoria', $termo)
                ->groupEnd();
        }

        return $builder->orderBy('id', 'ASC')->get()->getResultArray();
    }

    /**
     * Retorna a lista distinta de categorias cadastradas.
     *
     * @return list<string>
     */
    public function listarCategorias(): array
    {
        $rows = $this->select('categoria')
            ->distinct()
            ->orderBy('categoria', 'ASC')
            ->findAll();

        return array_column($rows, 'categoria');
    }

    /**
     * Retorna a lista distinta de marcas cadastradas.
     *
     * @return list<string>
     */
    public function listarMarcas(): array
    {
        $rows = $this->select('marca')
            ->distinct()
            ->orderBy('marca', 'ASC')
            ->findAll();

        return array_column($rows, 'marca');
    }
}
