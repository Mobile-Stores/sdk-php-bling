<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Cash registers and bank accounts (caixas endpoint).
 */
class CashAccounts extends BlingController{

    public function search(array $query = []){
        return $this->request('GET', 'caixas', [
            'query' => $query,
        ]);
    }

    public function create(array $data){
        return $this->request('POST', 'caixas', [
            'json' => $data,
        ]);
    }

    public function details($id){
        return $this->request('GET', vsprintf('caixas/%s', [
            $id
        ]));
    }

    public function update($id, array $data){
        return $this->request('PUT', vsprintf('caixas/%s', [
            $id
        ]), [
            'json' => $data,
        ]);
    }

    public function delete($id){
        return $this->request('DELETE', vsprintf('caixas/%s', [
            $id
        ]));
    }

}
