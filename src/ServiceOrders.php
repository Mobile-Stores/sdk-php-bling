<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Service orders.
 */
class ServiceOrders extends BlingController{

    public function search(array $query = []){
        return $this->request('GET', 'ordens/servico', [
            'query' => $query,
        ]);
    }

    public function create(array $data){
        return $this->request('POST', 'ordens/servico', [
            'json' => $data,
        ]);
    }

    public function details($id){
        return $this->request('GET', vsprintf('ordens/servico/%s', [
            $id
        ]));
    }

    public function update($id, array $data){
        return $this->request('PUT', vsprintf('ordens/servico/%s', [
            $id
        ]), [
            'json' => $data,
        ]);
    }

    public function delete($id){
        return $this->request('DELETE', vsprintf('ordens/servico/%s', [
            $id
        ]));
    }

    public function updateStatus($id, $statusId, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('PATCH', vsprintf('ordens/servico/%s/situacoes/%s', [
            $id,
            $statusId
        ]), $options);
    }

}
