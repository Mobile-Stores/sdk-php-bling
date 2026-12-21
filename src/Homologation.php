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

    public function create(array $data){
        return $this->request('POST', 'homologacao/produtos', [
            'json' => $data,
        ], true, true);
    }

    public function update($id, array $data){
        return $this->request('PUT', vsprintf('homologacao/produtos/%s', [
            $id
        ]), [
            'json' => $data,
        ], true, true);
    }

    public function delete($id){
        return $this->request('DELETE', vsprintf('homologacao/produtos/%s', [
            $id
        ]), [], true, true);
    }

    public function updateStatus($id, array $data = []){
        $options = [];
 
        if($data){
            $options['json'] = $data;
        }

        return $this->request('PATCH', vsprintf('homologacao/produtos/%s/situacoes', [
            $id
        ]), $options, true, true);
    }

}
