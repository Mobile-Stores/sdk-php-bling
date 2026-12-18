<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Logistics shipments.
 */
class LogisticsShipments extends BlingController{

    public function create(array $data){
        return $this->request('POST', 'logisticas/remessas', [
            'json' => $data,
        ]);
    }

    public function details($id){
        return $this->request('GET', vsprintf('logisticas/remessas/%s', [
            $id
        ]));
    }

    public function update($id, array $data){
        return $this->request('PUT', vsprintf('logisticas/remessas/%s', [
            $id
        ]), [
            'json' => $data,
        ]);
    }

    public function delete($id){
        return $this->request('DELETE', vsprintf('logisticas/remessas/%s', [
            $id
        ]));
    }

    public function searchByLogistics($logisticsId, array $query = []){
        return $this->request('GET', vsprintf('logisticas/%s/remessas', [
            $logisticsId
        ]), [
            'query' => $query,
        ]);
    }

}
