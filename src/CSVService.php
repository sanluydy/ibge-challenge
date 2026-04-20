<?php
class CSVService
{
    // Lê o arquivo input.csv
    public function read($file)
    {
        $rows = [];
        $handle = fopen($file, 'r');

        fgetcsv($handle);

        while (($data = fgetcsv($handle)) !== false) {
            $rows[] = [
                'municipio' => $data[0],
                'populacao' => (int)$data[1]
            ];
        }

        fclose($handle);

        return $rows;
    }

    // Escreve no arquivo resultado.csv
    public function write($file, $data)
    {
        $handle = fopen($file, 'w');

        fputcsv($handle, [
            'municipio_input',
            'populacao_input',
            'municipio_ibge',
            'uf',
            'regiao',
            'id_ibge',
            'status'
        ]);

        foreach ($data as $row) {
            fputcsv($handle, $row);
        }

        fclose($handle);
    }
}
