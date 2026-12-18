<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Custom fields.
 */
class CustomFields extends BlingController{

    public function modules(array $query = []){
        return $this->request('GET', 'campos-customizados/modulos', [
            'query' => $query,
        ]);
    }

    public function types(array $query = []){
        return $this->request('GET', 'campos-customizados/tipos', [
            'query' => $query,
        ]);
    }

    public function searchByModule($moduleId, array $query = []){
        return $this->request('GET', vsprintf('campos-customizados/modulos/%s', [
            $moduleId
        ]), [
            'query' => $query,
        ]);
    }

    public function details($id){
        return $this->request('GET', vsprintf('campos-customizados/%s', [
            $id
        ]));
    }

    public function update($id, array $data){
        return $this->request('PUT', vsprintf('campos-customizados/%s', [
            $id
        ]), [
            'json' => $data,
        ]);
    }

    public function delete($id){
        return $this->request('DELETE', vsprintf('campos-customizados/%s', [
            $id
        ]));
    }

    public function create(array $data){
        return $this->request('POST', 'campos-customizados', [
            'json' => $data,
        ]);
    }

    public function updateStatus($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('PATCH', vsprintf('campos-customizados/%s/situacoes', [
            $id
        ]), $options);
    }

}
