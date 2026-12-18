<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Contacts.
 */
class Contacts extends BlingController{

    public function search(array $query = []){
        return $this->request('GET', 'contatos', [
            'query' => $query,
        ]);
    }

    public function create(array $data){
        return $this->request('POST', 'contatos', [
            'json' => $data,
        ]);
    }

    public function deleteMany(array $query){
        return $this->request('DELETE', 'contatos', [
            'query' => $query,
        ]);
    }

    public function details($id){
        return $this->request('GET', vsprintf('contatos/%s', [
            $id
        ]));
    }

    public function update($id, array $data){
        return $this->request('PUT', vsprintf('contatos/%s', [
            $id
        ]), [
            'json' => $data,
        ]);
    }

    public function updatePartial($id, array $data){
        return $this->request('PATCH', vsprintf('contatos/%s', [
            $id
        ]), [
            'json' => $data,
        ]);
    }

    public function delete($id){
        return $this->request('DELETE', vsprintf('contatos/%s', [
            $id
        ]));
    }

    public function types($id, array $query = []){
        return $this->request('GET', vsprintf('contatos/%s/tipos', [
            $id
        ]), [
            'query' => $query,
        ]);
    }

    public function finalConsumer(array $query = []){
        return $this->request('GET', 'contatos/consumidor-final', [
            'query' => $query,
        ]);
    }

    public function updateStatus($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('PATCH', vsprintf('contatos/%s/situacoes', [
            $id
        ]), $options);
    }

    public function updateStatusMany(array $data){
        return $this->request('POST', 'contatos/situacoes', [
            'json' => $data,
        ]);
    }

}
