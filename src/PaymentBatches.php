<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Payment batches (borderos endpoint).
 */
class PaymentBatches extends BlingController{

    public function details($id){
        return $this->request('GET', vsprintf('borderos/%s', [
            $id
        ]));
    }

    public function delete($id){
        return $this->request('DELETE', vsprintf('borderos/%s', [
            $id
        ]));
    }

}
