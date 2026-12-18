<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Product groups.
 */
class ProductGroups extends BlingController{

    public function search(array $query = []){
        return $this->request('GET', 'grupos-produtos', [
            'query' => $query,
        ]);
    }

    public function create(array $data){
        return $this->request('POST', 'grupos-produtos', [
            'json' => $data,
        ]);
    }

    public function deleteMany(array $query){
        return $this->request('DELETE', 'grupos-produtos', [
            'query' => $query,
        ]);
    }

    public function details($id){
        return $this->request('GET', vsprintf('grupos-produtos/%s', [
            $id
        ]));
    }

    public function update($id, array $data){
        return $this->request('PUT', vsprintf('grupos-produtos/%s', [
            $id
        ]), [
            'json' => $data,
        ]);
    }

    public function delete($id){
        return $this->request('DELETE', vsprintf('grupos-produtos/%s', [
            $id
        ]));
    }

}
