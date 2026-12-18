<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Marketplace listings (anuncios endpoint).
 */
class Listings extends BlingController{

    public function search(array $query = []){
        return $this->request('GET', 'anuncios', [
            'query' => $query,
        ]);
    }

    public function create(array $data){
        return $this->request('POST', 'anuncios', [
            'json' => $data,
        ]);
    }

    public function details($id){
        return $this->request('GET', vsprintf('anuncios/%s', [
            $id
        ]));
    }

    public function update($id, array $data){
        return $this->request('PUT', vsprintf('anuncios/%s', [
            $id
        ]), [
            'json' => $data,
        ]);
    }

    public function delete($id){
        return $this->request('DELETE', vsprintf('anuncios/%s', [
            $id
        ]));
    }

    public function publish($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('POST', vsprintf('anuncios/%s/publicar', [
            $id
        ]), $options);
    }

    public function pause($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('POST', vsprintf('anuncios/%s/pausar', [
            $id
        ]), $options);
    }

}
