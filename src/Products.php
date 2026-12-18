<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Products.
 */
class Products extends BlingController{

    public function search(array $query = []){
        return $this->request('GET', 'produtos', [
            'query' => $query,
        ]);
    }

    public function create(array $data){
        return $this->request('POST', 'produtos', [
            'json' => $data,
        ]);
    }

    public function deleteMany(array $query){
        return $this->request('DELETE', 'produtos', [
            'query' => $query,
        ]);
    }

    public function details($id){
        return $this->request('GET', vsprintf('produtos/%s', [
            $id
        ]));
    }

    public function update($id, array $data){
        return $this->request('PUT', vsprintf('produtos/%s', [
            $id
        ]), [
            'json' => $data,
        ]);
    }

    public function delete($id){
        return $this->request('DELETE', vsprintf('produtos/%s', [
            $id
        ]));
    }

    public function updatePartial($id, array $data){
        return $this->request('PATCH', vsprintf('produtos/%s', [
            $id
        ]), [
            'json' => $data,
        ]);
    }

    public function updateStatus($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('PATCH', vsprintf('produtos/%s/situacoes', [
            $id
        ]), $options);
    }

    public function updateStatusMany(array $data){
        return $this->request('POST', 'produtos/situacoes', [
            'json' => $data,
        ]);
    }

}
