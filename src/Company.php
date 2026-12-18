<?php

namespace Bling;

use Bling\Core\BlingController;

class Company extends BlingController{

    /**
     * Basic data of the company linked to the token.
     */
    public function details(){
        return $this->request('GET', 'empresas/me/dados-basicos');
    }

}
