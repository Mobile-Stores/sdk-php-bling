<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Shared documents, read by share token.
 */
class SharedDocuments extends BlingController{

    public function details($token){
        return $this->request('GET', vsprintf('documentos-compartilhados/%s', [
            $token
        ]));
    }

}
