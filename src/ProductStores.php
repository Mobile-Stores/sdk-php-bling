<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Product store data (multi-store accounts).
 */
class ProductStores extends BlingController{

    public function search(array $query = []){
        return $this->request('GET', 'produtos/lojas', [
            'query' => $query,
        ]);
    }

    public function create(array $data){
        return $this->request('POST', 'produtos/lojas', [
            'json' => $data,
        ]);
    }

    public function details($id){
        return $this->request('GET', vsprintf('produtos/lojas/%s', [
            $id
        ]));
    }

    public function update($id, array $data){
        return $this->request('PUT', vsprintf('produtos/lojas/%s', [
            $id
        ]), [
            'json' => $data,
        ]);
    }

    public function delete($id){
        return $this->request('DELETE', vsprintf('produtos/lojas/%s', [
            $id
        ]));
    }

}
