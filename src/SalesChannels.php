<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Sales channels.
 */
class SalesChannels extends BlingController{

    public function search(array $query = []){
        return $this->request('GET', 'canais-venda', [
            'query' => $query,
        ]);
    }

    public function details($id){
        return $this->request('GET', vsprintf('canais-venda/%s', [
            $id
        ]));
    }

    public function types(array $query = []){
        return $this->request('GET', 'canais-venda/tipos', [
            'query' => $query,
        ]);
    }

}
