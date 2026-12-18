<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Accounts receivable.
 */
class Receivables extends BlingController{

    public function search(array $query = []){
        return $this->request('GET', 'contas/receber', [
            'query' => $query,
        ]);
    }

    public function create(array $data){
        return $this->request('POST', 'contas/receber', [
            'json' => $data,
        ]);
    }

    public function details($id){
        return $this->request('GET', vsprintf('contas/receber/%s', [
            $id
        ]));
    }

    public function update($id, array $data){
        return $this->request('PUT', vsprintf('contas/receber/%s', [
            $id
        ]), [
            'json' => $data,
        ]);
    }

    public function delete($id){
        return $this->request('DELETE', vsprintf('contas/receber/%s', [
            $id
        ]));
    }

    public function settle($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('POST', vsprintf('contas/receber/%s/baixar', [
            $id
        ]), $options);
    }

    public function searchSlips(array $query = []){
        return $this->request('GET', 'contas/receber/boletos', [
            'query' => $query,
        ]);
    }

    public function cancelSlips(array $data){
        return $this->request('POST', 'contas/receber/boletos/cancelar', [
            'json' => $data,
        ]);
    }

    public function attachments($id, array $query = []){
        return $this->request('GET', vsprintf('contas/receber/%s/anexos', [
            $id
        ]), [
            'query' => $query,
        ]);
    }

    public function addAttachment($id, array $options = []){
        return $this->request('POST', vsprintf('contas/receber/%s/anexos', [
            $id
        ]), $options);
    }

    public function deleteAttachment($id, $attachmentId){
        return $this->request('DELETE', vsprintf('contas/receber/%s/anexos/%s', [
            $id,
            $attachmentId
        ]));
    }

}
