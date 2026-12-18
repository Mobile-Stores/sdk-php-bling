<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Logistics services.
 */
class LogisticsServices extends BlingController{

    public function search(array $query = []){
        return $this->request('GET', 'logisticas/servicos', [
            'query' => $query,
        ]);
    }

    public function create(array $data){
        return $this->request('POST', 'logisticas/servicos', [
            'json' => $data,
        ]);
    }

    public function details($id){
        return $this->request('GET', vsprintf('logisticas/servicos/%s', [
            $id
        ]));
    }

    public function update($id, array $data){
        return $this->request('PUT', vsprintf('logisticas/servicos/%s', [
            $id
        ]), [
            'json' => $data,
        ]);
    }

    public function updateStatus($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('PATCH', vsprintf('logisticas/%s/situacoes', [
            $id
        ]), $options);
    }

}
