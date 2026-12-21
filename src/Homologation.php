<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Homologation products.
 */
class Homologation extends BlingController{

    public function search(array $query = []){
        return $this->request('GET', 'homologacao/produtos', [
            'query' => $query,
        ], true, true);
    }

    public function create(array $data, array $options = []){
        $options = array_merge($options, [
            'json' => $data,
        ]);
                        
        return $this->request('POST', 'homologacao/produtos', $options, true, true);
    }

    public function update($id, array $data, array $options = []){
        $options = array_merge($options, [
            'json' => $data,
        ]);
        
        return $this->request('PUT', vsprintf('homologacao/produtos/%s', [
            $id
        ]), $options, true, true);
    }

    public function delete($id, array $options = []){        
        return $this->request('DELETE', vsprintf('homologacao/produtos/%s', [
            $id
        ]), $options, true, true);
    }

    public function updateStatus($id, array $data = [], array $options = []){ 
        if($data){
            $options = array_merge($options, [
                'json' => $data,
            ]);
        }

        return $this->request('PATCH', vsprintf('homologacao/produtos/%s/situacoes', [
            $id
        ]), $options, true, true);
    }

}
