<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Sellers (vendedores endpoint).
 */
class Sellers extends BlingController{

    public function search(array $query = []){
        return $this->request('GET', 'vendedores', [
            'query' => $query,
        ]);
    }

    public function details($id){
        return $this->request('GET', vsprintf('vendedores/%s', [
            $id
        ]));
    }

}
