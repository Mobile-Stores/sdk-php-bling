<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Electronic service invoices (NFS-e).
 */
class ServiceInvoices extends BlingController{

    public function search(array $query = []){
        return $this->request('GET', 'nfse', [
            'query' => $query,
        ]);
    }

    public function create(array $data){
        return $this->request('POST', 'nfse', [
            'json' => $data,
        ]);
    }

    public function details($id){
        return $this->request('GET', vsprintf('nfse/%s', [
            $id
        ]));
    }

    public function delete($id){
        return $this->request('DELETE', vsprintf('nfse/%s', [
            $id
        ]));
    }

    public function send($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('POST', vsprintf('nfse/%s/enviar', [
            $id
        ]), $options);
    }

    public function cancel($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('POST', vsprintf('nfse/%s/cancelar', [
            $id
        ]), $options);
    }

    public function settings(array $query = []){
        return $this->request('GET', 'nfse/configuracoes', [
            'query' => $query,
        ]);
    }

    public function updateSettings(array $data){
        return $this->request('PUT', 'nfse/configuracoes', [
            'json' => $data,
        ]);
    }

}
