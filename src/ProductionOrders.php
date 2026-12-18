<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Production orders.
 */
class ProductionOrders extends BlingController{

    public function search(array $query = []){
        return $this->request('GET', 'ordens-producao', [
            'query' => $query,
        ]);
    }

    public function create(array $data){
        return $this->request('POST', 'ordens-producao', [
            'json' => $data,
        ]);
    }

    public function details($id){
        return $this->request('GET', vsprintf('ordens-producao/%s', [
            $id
        ]));
    }

    public function update($id, array $data){
        return $this->request('PUT', vsprintf('ordens-producao/%s', [
            $id
        ]), [
            'json' => $data,
        ]);
    }

    public function delete($id){
        return $this->request('DELETE', vsprintf('ordens-producao/%s', [
            $id
        ]));
    }

    public function updateStatus($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('PUT', vsprintf('ordens-producao/%s/situacoes', [
            $id
        ]), $options);
    }

    public function generateOnDemand(array $data){
        return $this->request('POST', 'ordens-producao/gerar-sob-demanda', [
            'json' => $data,
        ]);
    }

}
