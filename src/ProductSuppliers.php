<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Product suppliers.
 */
class ProductSuppliers extends BlingController{

    public function search(array $query = []){
        return $this->request('GET', 'produtos/fornecedores', [
            'query' => $query,
        ]);
    }

    public function create(array $data){
        return $this->request('POST', 'produtos/fornecedores', [
            'json' => $data,
        ]);
    }

    public function details($id){
        return $this->request('GET', vsprintf('produtos/fornecedores/%s', [
            $id
        ]));
    }

    public function update($id, array $data){
        return $this->request('PUT', vsprintf('produtos/fornecedores/%s', [
            $id
        ]), [
            'json' => $data,
        ]);
    }

    public function delete($id){
        return $this->request('DELETE', vsprintf('produtos/fornecedores/%s', [
            $id
        ]));
    }

    public function updatePartial($id, array $data){
        return $this->request('PATCH', vsprintf('produtos/fornecedores/%s', [
            $id
        ]), [
            'json' => $data,
        ]);
    }

}
