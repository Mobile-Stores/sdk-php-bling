<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Logistics objects.
 */
class LogisticsObjects extends BlingController{

    public function create(array $data){
        return $this->request('POST', 'logisticas/objetos', [
            'json' => $data,
        ]);
    }

    public function details($id){
        return $this->request('GET', vsprintf('logisticas/objetos/%s', [
            $id
        ]));
    }

    public function update($id, array $data){
        return $this->request('PUT', vsprintf('logisticas/objetos/%s', [
            $id
        ]), [
            'json' => $data,
        ]);
    }

    public function delete($id){
        return $this->request('DELETE', vsprintf('logisticas/objetos/%s', [
            $id
        ]));
    }

}
