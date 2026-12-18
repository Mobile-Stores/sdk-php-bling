<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Logistics labels.
 */
class LogisticsLabels extends BlingController{

    public function search(array $query = []){
        return $this->request('GET', 'logisticas/etiquetas', [
            'query' => $query,
        ]);
    }

}
