<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Commercial proposals (propostas-comerciais endpoint).
 */
class Proposals extends BlingController{

    public function search(array $query = []){
        return $this->request('GET', 'propostas-comerciais', [
            'query' => $query,
        ]);
    }

    public function create(array $data){
        return $this->request('POST', 'propostas-comerciais', [
            'json' => $data,
        ]);
    }

    public function deleteMany(array $query){
        return $this->request('DELETE', 'propostas-comerciais', [
            'query' => $query,
        ]);
    }

    public function details($id){
        return $this->request('GET', vsprintf('propostas-comerciais/%s', [
            $id
        ]));
    }

    public function update($id, array $data){
        return $this->request('PUT', vsprintf('propostas-comerciais/%s', [
            $id
        ]), [
            'json' => $data,
        ]);
    }

    public function delete($id){
        return $this->request('DELETE', vsprintf('propostas-comerciais/%s', [
            $id
        ]));
    }

    public function updateStatus($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('PATCH', vsprintf('propostas-comerciais/%s/situacoes', [
            $id
        ]), $options);
    }

}
