<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Custom statuses (situacoes endpoint).
 */
class Statuses extends BlingController{

    public function create(array $data){
        return $this->request('POST', 'situacoes', [
            'json' => $data,
        ]);
    }

    public function details($id){
        return $this->request('GET', vsprintf('situacoes/%s', [
            $id
        ]));
    }

    public function update($id, array $data){
        return $this->request('PUT', vsprintf('situacoes/%s', [
            $id
        ]), [
            'json' => $data,
        ]);
    }

    public function delete($id){
        return $this->request('DELETE', vsprintf('situacoes/%s', [
            $id
        ]));
    }

}
