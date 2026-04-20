<?php
require_once 'src/IBGEService.php';
require_once 'src/CSVService.php';
require_once 'src/Normalizer.php';
require_once 'src/Matcher.php';
require_once 'src/StatsService.php';
require_once 'src/HttpClient.php';

$inputFile = 'input.csv';
$outputFile = 'resultado.csv';

$csvService = new CSVService();
$ibgeService = new IBGEService();
$matcher = new Matcher();
$statsService = new StatsService();
$http = new HttpClient();

// 1. Ler CSV
$rows = $csvService->read($inputFile);

// 2. Buscar dados IBGE
$municipiosIBGE = $ibgeService->getMunicipios();

// Indexar
$index = $matcher->buildIndex($municipiosIBGE);

$result = [];

foreach ($rows as $row) {
    $match = $matcher->find($row['municipio'], $index);

    if ($match['status'] === 'OK') {
        $result[] = [
            $row['municipio'],
            $row['populacao'],
            $match['data']['nome'],
            $match['data']['uf'],
            $match['data']['regiao'],
            $match['data']['id'],
            'OK'
        ];
    } else {
        $result[] = [
            $row['municipio'],
            $row['populacao'],
            '',
            '',
            '',
            '',
            $match['status']
        ];
    }
}

// 3. Salvar CSV
$csvService->write($outputFile, $result);

// 4. Estatísticas
$stats = $statsService->calculate($result);

// 5. Enviar para API
$ACCESS_TOKEN = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im15bnhsdWJ5a3lsbmNpbnR0Z2d1Iiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjUxODg2NzAsImV4cCI6MjA4MDc2NDY3MH0.Z-zqiD6_tjnF2WLU167z7jT5NzZaG72dWH0dpQW1N-Y';

$response = $http->post(
    'https://mynxlubykylncinttggu.functions.supabase.co/ibge-submit',
    $stats,
    $ACCESS_TOKEN
);

echo "Score: " . $response['score'] . PHP_EOL;
echo "Feedback: " . $response['feedback'] . PHP_EOL;
