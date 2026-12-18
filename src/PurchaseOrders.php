<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Purchase orders.
 */
class PurchaseOrders extends BlingController{

    public function search(array $query = []){
        return $this->request('GET', 'pedidos/compras', [
            'query' => $query,
        ]);
    }

    public function create(array $data){
        return $this->request('POST', 'pedidos/compras', [
            'json' => $data,
        ]);
    }

    public function details($id){
        return $this->request('GET', vsprintf('pedidos/compras/%s', [
            $id
        ]));
    }

    public function update($id, array $data){
        return $this->request('PUT', vsprintf('pedidos/compras/%s', [
            $id
        ]), [
            'json' => $data,
        ]);
    }

    public function delete($id){
        return $this->request('DELETE', vsprintf('pedidos/compras/%s', [
            $id
        ]));
    }

    public function updateStatus($id, $statusId, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('PATCH', vsprintf('pedidos/compras/%s/situacoes/%s', [
            $id,
            $statusId
        ]), $options);
    }

    public function postAccounts($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('POST', vsprintf('pedidos/compras/%s/lancar-contas', [
            $id
        ]), $options);
    }

    public function reverseAccounts($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('POST', vsprintf('pedidos/compras/%s/estornar-contas', [
            $id
        ]), $options);
    }

    public function postStock($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('POST', vsprintf('pedidos/compras/%s/lancar-estoque', [
            $id
        ]), $options);
    }

    public function reverseStock($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('POST', vsprintf('pedidos/compras/%s/estornar-estoque', [
            $id
        ]), $options);
    }

}
