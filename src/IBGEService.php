<?php
class IBGEService
{
    public function getMunicipios()
    {
        $url = "https://servicodados.ibge.gov.br/api/v1/localidades/municipios";

        $response = file_get_contents($url);

        if (! $response) {
            throw new Exception('Erro ao acessar API IBGE');
        }

        $data = json_decode($response, true);

        return array_map(function ($m) {
            return [
                'id'     => $m['id'],
                'nome'   => $m['nome'],
                'uf'     => $m['microrregiao']['mesorregiao']['UF']['sigla'],
                'regiao' => $m['microrregiao']['mesorregiao']['UF']['regiao']['nome']
            ];
        }, $data);
    }
}
