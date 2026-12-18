<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Logistics.
 */
class Logistics extends BlingController{

    public function search(array $query = []){
        return $this->request('GET', 'logisticas', [
            'query' => $query,
        ]);
    }

    public function create(array $data){
        return $this->request('POST', 'logisticas', [
            'json' => $data,
        ]);
    }

    public function details($id){
        return $this->request('GET', vsprintf('logisticas/%s', [
            $id
        ]));
    }

    public function update($id, array $data){
        return $this->request('PUT', vsprintf('logisticas/%s', [
            $id
        ]), [
            'json' => $data,
        ]);
    }

    public function delete($id){
        return $this->request('DELETE', vsprintf('logisticas/%s', [
            $id
        ]));
    }

}
