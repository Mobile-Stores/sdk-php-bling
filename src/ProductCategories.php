<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Product categories.
 */
class ProductCategories extends BlingController{

    public function search(array $query = []){
        return $this->request('GET', 'categorias/produtos', [
            'query' => $query,
        ]);
    }

    public function create(array $data){
        return $this->request('POST', 'categorias/produtos', [
            'json' => $data,
        ]);
    }

    public function details($id){
        return $this->request('GET', vsprintf('categorias/produtos/%s', [
            $id
        ]));
    }

    public function update($id, array $data){
        return $this->request('PUT', vsprintf('categorias/produtos/%s', [
            $id
        ]), [
            'json' => $data,
        ]);
    }

    public function delete($id){
        return $this->request('DELETE', vsprintf('categorias/produtos/%s', [
            $id
        ]));
    }

}
