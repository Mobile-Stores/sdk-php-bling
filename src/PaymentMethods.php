<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Payment methods (formas-pagamentos endpoint).
 */
class PaymentMethods extends BlingController{

    public function search(array $query = []){
        return $this->request('GET', 'formas-pagamentos', [
            'query' => $query,
        ]);
    }

    public function create(array $data){
        return $this->request('POST', 'formas-pagamentos', [
            'json' => $data,
        ]);
    }

    public function details($id){
        return $this->request('GET', vsprintf('formas-pagamentos/%s', [
            $id
        ]));
    }

    public function update($id, array $data){
        return $this->request('PUT', vsprintf('formas-pagamentos/%s', [
            $id
        ]), [
            'json' => $data,
        ]);
    }

    public function delete($id){
        return $this->request('DELETE', vsprintf('formas-pagamentos/%s', [
            $id
        ]));
    }

    public function updateDefault($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('PATCH', vsprintf('formas-pagamentos/%s/padrao', [
            $id
        ]), $options);
    }

    public function updateStatus($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('PATCH', vsprintf('formas-pagamentos/%s/situacao', [
            $id
        ]), $options);
    }

}
