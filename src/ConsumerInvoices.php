<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Consumer electronic invoices (NFC-e).
 */
class ConsumerInvoices extends BlingController{

    public function search(array $query = []){
        return $this->request('GET', 'nfce', [
            'query' => $query,
        ]);
    }

    public function create(array $data){
        return $this->request('POST', 'nfce', [
            'json' => $data,
        ]);
    }

    public function details($id){
        return $this->request('GET', vsprintf('nfce/%s', [
            $id
        ]));
    }

    public function update($id, array $data){
        return $this->request('PUT', vsprintf('nfce/%s', [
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

        return $this->request('POST', vsprintf('nfce/%s/enviar', [
            $id
        ]), $options);
    }

    public function postAccounts($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('POST', vsprintf('nfce/%s/lancar-contas', [
            $id
        ]), $options);
    }

    public function reverseAccounts($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('POST', vsprintf('nfce/%s/estornar-contas', [
            $id
        ]), $options);
    }

    public function postStock($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('POST', vsprintf('nfce/%s/lancar-estoque', [
            $id
        ]), $options);
    }

    public function postStockToWarehouse($id, $warehouseId, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('POST', vsprintf('nfce/%s/lancar-estoque/%s', [
            $id,
            $warehouseId
        ]), $options);
    }

    public function reverseStock($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('POST', vsprintf('nfce/%s/estornar-estoque', [
            $id
        ]), $options);
    }

}
