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
        ]);
    }

    public function create(array $data){
        return $this->request('POST', 'homologacao/produtos', [
            'json' => $data,
        ]);
    }

    public function update($id, array $data){
        return $this->request('PUT', vsprintf('homologacao/produtos/%s', [
            $id
        ]), [
            'json' => $data,
        ]);
    }

    public function delete($id){
        return $this->request('DELETE', vsprintf('homologacao/produtos/%s', [
            $id
        ]));
    }

    public function updateStatus($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('PATCH', vsprintf('homologacao/produtos/%s/situacoes', [
            $id
        ]), $options);
    }

}
