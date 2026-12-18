<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Warehouses (depositos endpoint).
 */
class Warehouses extends BlingController{

    public function search(array $query = []){
        return $this->request('GET', 'depositos', [
            'query' => $query,
        ]);
    }

    public function create(array $data){
        return $this->request('POST', 'depositos', [
            'json' => $data,
        ]);
    }

    public function details($id){
        return $this->request('GET', vsprintf('depositos/%s', [
            $id
        ]));
    }

    public function update($id, array $data){
        return $this->request('PUT', vsprintf('depositos/%s', [
            $id
        ]), [
            'json' => $data,
        ]);
    }

}
