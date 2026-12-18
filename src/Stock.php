<?php

namespace Bling;

use Bling\Core\BlingController;

class Stock extends BlingController{

    /**
     * Stock balance of the given products (all warehouses).
     *
     * @param array $productIds Product IDs (sent as idsProdutos[]).
     */
    public function balances(array $productIds){
        return $this->request('GET', 'estoques/saldos', [
            'query' => $this->productIdsQuery($productIds),
        ]);
    }

    /**
     * Stock balance of the given products in a single warehouse.
     *
     * @param array $productIds Product IDs (sent as idsProdutos[]).
     */
    public function balancesByWarehouse($warehouseId, array $productIds = []){
        return $this->request('GET', vsprintf('estoques/saldos/%s', [
            $warehouseId
        ]), [
            'query' => $this->productIdsQuery($productIds),
        ]);
    }

    /**
     * Posts a stock movement (inbound, outbound or balance).
     */
    public function launch(array $data){
        return $this->request('POST', 'estoques', [
            'json' => $data,
        ]);
    }

    public function update($id, array $data){
        return $this->request('PUT', vsprintf('estoques/%s', [
            $id
        ]), [
            'json' => $data,
        ]);
    }

    protected function productIdsQuery(array $productIds): string {
        return implode('&', array_map(function($id){
            return 'idsProdutos%5B%5D=' . urlencode((string)$id);
        }, $productIds));
    }

}
