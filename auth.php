<?php
class SupabaseAuth
{
    private $baseUrl = "https://mynxlubykylncinttggu.supabase.co";
    private $apiKey = "SUA_SUPABASE_ANON_KEY_AQUI";

    public function signup($email, $password, $nome)
    {
        $url = $this->baseUrl . "/auth/v1/signup";

        $payload = [
            'email'    => $email,
            'password' => $password,
            'data'     => [
                'nome' => $nome
            ]
        ];

        return $this->request($url, $payload);
    }

    public function login($email, $password)
    {
        $url = $this->baseUrl . "/auth/v1/token?grant_type=password";

        $payload = [
            'email'    => $email,
            'password' => $password
        ];

        return $this->request($url, $payload);
    }

    private function request($url, $data)
    {
        $ch = curl_init($url);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);

        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Content-Type: application/json",
            "apikey: " . $this->apiKey
        ]);

        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            throw new Exception("Erro CURL: " . curl_error($ch));
        }

        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        curl_close($ch);

        return [
            "status" => $httpCode,
            "data" => json_decode($response, true)
        ];
    }
}
