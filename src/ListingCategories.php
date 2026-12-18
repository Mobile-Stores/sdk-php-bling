<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Marketplace listing categories.
 */
class ListingCategories extends BlingController{

    public function search(array $query = []){
        return $this->request('GET', 'anuncios/categorias', [
            'query' => $query,
        ]);
    }

    public function details($id){
        return $this->request('GET', vsprintf('anuncios/categorias/%s', [
            $id
        ]));
    }

}
