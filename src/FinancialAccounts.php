<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Financial accounts (contas-contabeis endpoint).
 */
class FinancialAccounts extends BlingController{

    public function search(array $query = []){
        return $this->request('GET', 'contas-contabeis', [
            'query' => $query,
        ]);
    }

    public function details($id){
        return $this->request('GET', vsprintf('contas-contabeis/%s', [
            $id
        ]));
    }

}
