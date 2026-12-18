<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Contact types.
 */
class ContactTypes extends BlingController{

    public function search(array $query = []){
        return $this->request('GET', 'contatos/tipos', [
            'query' => $query,
        ]);
    }

}
