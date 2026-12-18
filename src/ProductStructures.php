<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Product structures (compositions).
 */
class ProductStructures extends BlingController{

    public function details($id){
        return $this->request('GET', vsprintf('produtos/estruturas/%s', [
            $id
        ]));
    }

    public function update($id, array $data){
        return $this->request('PUT', vsprintf('produtos/estruturas/%s', [
            $id
        ]), [
            'json' => $data,
        ]);
    }

    public function addComponents($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('POST', vsprintf('produtos/estruturas/%s/componentes', [
            $id
        ]), $options);
    }

    public function removeComponents($id, array $query){
        return $this->request('DELETE', vsprintf('produtos/estruturas/%s/componentes', [
            $id
        ]), [
            'query' => $query,
        ]);
    }

    public function updateComponent($id, $componentId, array $data){
        return $this->request('PATCH', vsprintf('produtos/estruturas/%s/componentes/%s', [
            $id,
            $componentId
        ]), [
            'json' => $data,
        ]);
    }

    public function deleteMany(array $query){
        return $this->request('DELETE', 'produtos/estruturas', [
            'query' => $query,
        ]);
    }

}
