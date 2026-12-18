<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Status modules: lists the statuses, actions and transitions of each system module.
 */
class StatusModules extends BlingController{

    public function search(array $query = []){
        return $this->request('GET', 'situacoes/modulos', [
            'query' => $query,
        ]);
    }

    public function details($moduleId){
        return $this->request('GET', vsprintf('situacoes/modulos/%s', [
            $moduleId
        ]));
    }

    public function actions($moduleId, array $query = []){
        return $this->request('GET', vsprintf('situacoes/modulos/%s/acoes', [
            $moduleId
        ]), [
            'query' => $query,
        ]);
    }

    public function transitions($moduleId, array $query = []){
        return $this->request('GET', vsprintf('situacoes/modulos/%s/transicoes', [
            $moduleId
        ]), [
            'query' => $query,
        ]);
    }

}
