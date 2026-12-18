<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Price lists.
 */
class PriceLists extends BlingController{

    public function search(array $query = []){
        return $this->request('GET', 'listas-precos', [
            'query' => $query,
        ]);
    }

    public function details($id){
        return $this->request('GET', vsprintf('listas-precos/%s', [
            $id
        ]));
    }

    public function products($id, array $query = []){
        return $this->request('GET', vsprintf('listas-precos/%s/produtos', [
            $id
        ]), [
            'query' => $query,
        ]);
    }

    public function productValues(array $query = []){
        return $this->request('GET', 'listas-precos/produtos', [
            'query' => $query,
        ]);
    }

}
