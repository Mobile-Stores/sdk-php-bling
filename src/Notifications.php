<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Notifications.
 */
class Notifications extends BlingController{

    public function search(array $query = []){
        return $this->request('GET', 'notificacoes', [
            'query' => $query,
        ]);
    }

    public function confirmRead($id, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('POST', vsprintf('notificacoes/%s/confirmar-leitura', [
            $id
        ]), $options);
    }

    public function count(array $query = []){
        return $this->request('GET', 'notificacoes/quantidade', [
            'query' => $query,
        ]);
    }

}
