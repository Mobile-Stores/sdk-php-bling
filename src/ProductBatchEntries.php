<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Product batch entries and batch balances.
 */
class ProductBatchEntries extends BlingController{

    public function search($batchId, array $query = []){
        return $this->request('GET', vsprintf('produtos/lotes/%s/lancamentos', [
            $batchId
        ]), [
            'query' => $query,
        ]);
    }

    public function create($batchId, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('POST', vsprintf('produtos/lotes/%s/lancamentos', [
            $batchId
        ]), $options);
    }

    public function details($entryId){
        return $this->request('GET', vsprintf('produtos/lotes/lancamentos/%s', [
            $entryId
        ]));
    }

    public function updateAttribute($entryId, array $data){
        return $this->request('PATCH', vsprintf('produtos/lotes/lancamentos/%s', [
            $entryId
        ]), [
            'json' => $data,
        ]);
    }

    public function balance($productId, $batchId, $warehouseId, array $query = []){
        return $this->request('GET', vsprintf('produtos/%s/lotes/%s/depositos/%s/saldo', [
            $productId,
            $batchId,
            $warehouseId
        ]), [
            'query' => $query,
        ]);
    }

    public function balanceByWarehouse($productId, $warehouseId, array $query = []){
        return $this->request('GET', vsprintf('produtos/%s/lotes/depositos/%s/saldo', [
            $productId,
            $warehouseId
        ]), [
            'query' => $query,
        ]);
    }

    public function balanceSumByWarehouse($productId, $warehouseId, array $query = []){
        return $this->request('GET', vsprintf('produtos/%s/lotes/depositos/%s/saldo/soma', [
            $productId,
            $warehouseId
        ]), [
            'query' => $query,
        ]);
    }

    public function balanceSum($productId, array $query = []){
        return $this->request('GET', vsprintf('produtos/%s/lotes/saldo/soma', [
            $productId
        ]), [
            'query' => $query,
        ]);
    }

}
