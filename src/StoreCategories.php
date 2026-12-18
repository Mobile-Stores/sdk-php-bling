<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Store categories (multi-store accounts).
 */
class StoreCategories extends BlingController{

    public function search(array $query = []){
        return $this->request('GET', 'categorias/lojas', [
            'query' => $query,
        ]);
    }

    public function create(array $data){
        return $this->request('POST', 'categorias/lojas', [
            'json' => $data,
        ]);
    }

    public function details($id){
        return $this->request('GET', vsprintf('categorias/lojas/%s', [
            $id
        ]));
    }

    public function update($id, array $data){
        return $this->request('PUT', vsprintf('categorias/lojas/%s', [
            $id
        ]), [
            'json' => $data,
        ]);
    }

    public function delete($id){
        return $this->request('DELETE', vsprintf('categorias/lojas/%s', [
            $id
        ]));
    }

}
