<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Sales orders (pedidos/vendas endpoint). Status IDs vary per account: list them with StatusModules.
 */
class Orders extends BlingController{

    public function search(array $query = []){
        return $this->request('GET', 'pedidos/vendas', [
            'query' => $query,
        ]);
    }

    public function create(array $data){
        return $this->request('POST', 'pedidos/vendas', [
            'json' => $data,
        ]);
    }

    public function deleteMany(array $query){
        return $this->request('DELETE', 'pedidos/vendas', [
            'query' => $query,
        ]);
    }

    public function details($id){
        return $this->request('GET', vsprintf('pedidos/vendas/%s', [
            $id
        ]));
    }

    public function update($id, array $data){
        return $this->request('PUT', vsprintf('pedidos/vendas/%s', [
            $id
        ]), [
            'json' => $data,
        ]);
    }

    public function updatePartial($id, array $data){
        return $this->request('PATCH', vsprintf('pedidos/vendas/%s', [
            $id
        ]), [
            'json' => $data,
        ]);
    }

    public function delete($id){
        return $this->request('DELETE', vsprintf('pedidos/vendas/%s', [
            $id
        ]));
    }

    public function updateStatus($id, $statusId, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('PATCH', vsprintf('pedidos/vendas/%s/situacoes/%s', [
            $id,
            $statusId
        ]), $options);
    }

    public function postStockToWarehouse($id, $warehouseId, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('POST', vsprintf('pedidos/vendas/%s/lancar-estoque/%s', [
            $id,
            $warehouseId
        ]), $options);
    }

    public function postStock($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('POST', vsprintf('pedidos/vendas/%s/lancar-estoque', [
            $id
        ]), $options);
    }

    public function reverseStock($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('POST', vsprintf('pedidos/vendas/%s/estornar-estoque', [
            $id
        ]), $options);
    }

    public function postAccounts($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('POST', vsprintf('pedidos/vendas/%s/lancar-contas', [
            $id
        ]), $options);
    }

    public function reverseAccounts($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('POST', vsprintf('pedidos/vendas/%s/estornar-contas', [
            $id
        ]), $options);
    }

    public function generateInvoice($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('POST', vsprintf('pedidos/vendas/%s/gerar-nfe', [
            $id
        ]), $options);
    }

    public function generateConsumerInvoice($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('POST', vsprintf('pedidos/vendas/%s/gerar-nfce', [
            $id
        ]), $options);
    }

}
