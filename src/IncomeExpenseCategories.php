<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Income and expense categories.
 */
class IncomeExpenseCategories extends BlingController{

    public function search(array $query = []){
        return $this->request('GET', 'categorias/receitas-despesas', [
            'query' => $query,
        ]);
    }

    public function create(array $data){
        return $this->request('POST', 'categorias/receitas-despesas', [
            'json' => $data,
        ]);
    }

    public function deleteMany(array $query){
        return $this->request('DELETE', 'categorias/receitas-despesas', [
            'query' => $query,
        ]);
    }

    public function details($id){
        return $this->request('GET', vsprintf('categorias/receitas-despesas/%s', [
            $id
        ]));
    }

    public function update($id, array $data){
        return $this->request('PUT', vsprintf('categorias/receitas-despesas/%s', [
            $id
        ]), [
            'json' => $data,
        ]);
    }

    public function delete($id){
        return $this->request('DELETE', vsprintf('categorias/receitas-despesas/%s', [
            $id
        ]));
    }

}
