<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Status transitions.
 */
class StatusTransitions extends BlingController{

    public function create(array $data){
        return $this->request('POST', 'situacoes/transicoes', [
            'json' => $data,
        ]);
    }

    public function details($id){
        return $this->request('GET', vsprintf('situacoes/transicoes/%s', [
            $id
        ]));
    }

    public function update($id, array $data){
        return $this->request('PUT', vsprintf('situacoes/transicoes/%s', [
            $id
        ]), [
            'json' => $data,
        ]);
    }

    public function delete($id){
        return $this->request('DELETE', vsprintf('situacoes/transicoes/%s', [
            $id
        ]));
    }

}
