<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Contracts.
 */
class Contracts extends BlingController{

    public function search(array $query = []){
        return $this->request('GET', 'contratos', [
            'query' => $query,
        ]);
    }

    public function create(array $data){
        return $this->request('POST', 'contratos', [
            'json' => $data,
        ]);
    }

    public function details($id){
        return $this->request('GET', vsprintf('contratos/%s', [
            $id
        ]));
    }

    public function update($id, array $data){
        return $this->request('PUT', vsprintf('contratos/%s', [
            $id
        ]), [
            'json' => $data,
        ]);
    }

    public function delete($id){
        return $this->request('DELETE', vsprintf('contratos/%s', [
            $id
        ]));
    }

}
