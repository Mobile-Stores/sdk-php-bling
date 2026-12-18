<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Product batches.
 */
class ProductBatches extends BlingController{

    public function search(array $query = []){
        return $this->request('GET', 'produtos/lotes', [
            'query' => $query,
        ]);
    }

    public function createMany(array $data){
        return $this->request('PUT', 'produtos/lotes', [
            'json' => $data,
        ]);
    }

    public function deleteMany(array $query){
        return $this->request('DELETE', 'produtos/lotes', [
            'query' => $query,
        ]);
    }

    public function details($id){
        return $this->request('GET', vsprintf('produtos/lotes/%s', [
            $id
        ]));
    }

    public function update($id, array $data){
        return $this->request('PUT', vsprintf('produtos/lotes/%s', [
            $id
        ]), [
            'json' => $data,
        ]);
    }

    public function searchBatchControlled(array $query = []){
        return $this->request('GET', 'produtos/lotes/controla-lote', [
            'query' => $query,
        ]);
    }

    public function disableBatchControl($productId, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('POST', vsprintf('produtos/%s/lotes/controla-lote/desativar', [
            $productId
        ]), $options);
    }

    public function updateStatus($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('PATCH', vsprintf('produtos/lotes/%s/status', [
            $id
        ]), $options);
    }

}
