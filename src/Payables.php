<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Accounts payable.
 */
class Payables extends BlingController{

    public function search(array $query = []){
        return $this->request('GET', 'contas/pagar', [
            'query' => $query,
        ]);
    }

    public function create(array $data){
        return $this->request('POST', 'contas/pagar', [
            'json' => $data,
        ]);
    }

    public function details($id){
        return $this->request('GET', vsprintf('contas/pagar/%s', [
            $id
        ]));
    }

    public function update($id, array $data){
        return $this->request('PUT', vsprintf('contas/pagar/%s', [
            $id
        ]), [
            'json' => $data,
        ]);
    }

    public function delete($id){
        return $this->request('DELETE', vsprintf('contas/pagar/%s', [
            $id
        ]));
    }

    public function settle($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('POST', vsprintf('contas/pagar/%s/baixar', [
            $id
        ]), $options);
    }

    public function attachments($id, array $query = []){
        return $this->request('GET', vsprintf('contas/pagar/%s/anexos', [
            $id
        ]), [
            'query' => $query,
        ]);
    }

    public function addAttachment($id, array $options = []){
        return $this->request('POST', vsprintf('contas/pagar/%s/anexos', [
            $id
        ]), $options);
    }

    public function deleteAttachment($id, $attachmentId){
        return $this->request('DELETE', vsprintf('contas/pagar/%s/anexos/%s', [
            $id,
            $attachmentId
        ]));
    }

}
