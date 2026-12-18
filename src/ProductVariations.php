<?php

namespace Bling;

use Bling\Core\BlingController;

/**
 * Product variations.
 */
class ProductVariations extends BlingController{

    public function search($parentProductId, array $query = []){
        return $this->request('GET', vsprintf('produtos/variacoes/%s', [
            $parentProductId
        ]), [
            'query' => $query,
        ]);
    }

    public function generateCombinations(array $data){
        return $this->request('POST', 'produtos/variacoes/atributos/gerar-combinacoes', [
            'json' => $data,
        ]);
    }

    public function updateAttribute($parentProductId, array $data = []){
        $options = [];

        if($data){
            $options['json'] = $data;
        }

        return $this->request('PATCH', vsprintf('produtos/variacoes/%s/atributos', [
            $parentProductId
        ]), $options);
    }

}
