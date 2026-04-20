<?php
class StatsService
{
    public function calculate($rows)
    {
        $stats = [
            'total_municipios' => count($rows),
            'total_ok' => 0,
            'total_nao_encontrado' => 0,
            'total_erro_api' => 0,
            'pop_total_ok' => 0,
            'medias_por_regiao' => []
        ];

        $regioes = [];

        foreach ($rows as $r) {
            $status = $r[6];

            if ($status === 'OK') {
                $stats['total_ok']++;
                $stats['pop_total_ok'] += $r[1];

                $regiao = $r[4];

                if (!isset($regioes[$regiao])) {
                    $regioes[$regiao] = ['total' => 0, 'count' => 0];
                }

                $regioes[$regiao]['total'] += $r[1];
                $regioes[$regiao]['count']++;
            } elseif ($status === 'NAO_ENCONTRADO') {
                $stats['total_nao_encontrado']++;
            } else {
                $stats['total_erro_api']++;
            }
        }

        foreach ($regioes as $regiao => $data) {
            $stats['medias_por_regiao'][$regiao] =
                $data['total'] / $data['count'];
        }

        return ['stats' => $stats];
    }
}
