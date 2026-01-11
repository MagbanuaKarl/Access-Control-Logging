<?php

class HikvisionClient
{
    public function __construct(
        private string $ip,
        private string $username,
        private string $password
    ) {}

    public function fetchEvents(string $start, string $end, int $limit): array
    {
        $payload = [
            'AcsEventCond' => [
                'searchID' => uniqid(),
                'searchResultPosition' => 0,
                'maxResults' => $limit,
                'startTime' => $start,
                'endTime'   => $end,
                'major'     => 5,
                'minor'     => 0,
            ]
        ];

        $ch = curl_init("http://{$this->ip}/ISAPI/AccessControl/AcsEvent?format=json");

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_HTTPAUTH => CURLAUTH_DIGEST,
            CURLOPT_USERPWD => "{$this->username}:{$this->password}",
            CURLOPT_TIMEOUT => 10
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        $data = json_decode($response, true);
        return $data['AcsEvent']['InfoList'] ?? [];
    }
}
