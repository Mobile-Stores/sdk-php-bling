<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Operation natures (naturezas-operacoes endpoint).
 */
class OperationNatures extends BlingController{

    public function search(array $query = []){
        return $this->request('GET', 'naturezas-operacoes', [
            'query' => $query,
        ]);
    }

    public function getTaxation($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('POST', vsprintf('naturezas-operacoes/%s/obter-tributacao', [
            $id
        ]), $options);
    }

}
