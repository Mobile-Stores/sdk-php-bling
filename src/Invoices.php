<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Electronic invoices (NF-e).
 */
class Invoices extends BlingController{

    public function search(array $query = []){
        return $this->request('GET', 'nfe', [
            'query' => $query,
        ]);
    }

    public function create(array $data){
        return $this->request('POST', 'nfe', [
            'json' => $data,
        ]);
    }

    public function deleteMany(array $query){
        return $this->request('DELETE', 'nfe', [
            'query' => $query,
        ]);
    }

    public function details($id){
        return $this->request('GET', vsprintf('nfe/%s', [
            $id
        ]));
    }

    public function update($id, array $data){
        return $this->request('PUT', vsprintf('nfe/%s', [
            $id
        ]), [
            'json' => $data,
        ]);
    }

    public function send($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('POST', vsprintf('nfe/%s/enviar', [
            $id
        ]), $options);
    }

    public function postAccounts($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('POST', vsprintf('nfe/%s/lancar-contas', [
            $id
        ]), $options);
    }

    public function reverseAccounts($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('POST', vsprintf('nfe/%s/estornar-contas', [
            $id
        ]), $options);
    }

    public function postStock($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('POST', vsprintf('nfe/%s/lancar-estoque', [
            $id
        ]), $options);
    }

    public function postStockToWarehouse($id, $warehouseId, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('POST', vsprintf('nfe/%s/lancar-estoque/%s', [
            $id,
            $warehouseId
        ]), $options);
    }

    public function reverseStock($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('POST', vsprintf('nfe/%s/estornar-estoque', [
            $id
        ]), $options);
    }

    public function byAccessKey($accessKey){
        return $this->request('GET', vsprintf('nfe/documento/%s', [
            $accessKey
        ]));
    }

}
