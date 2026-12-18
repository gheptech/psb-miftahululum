<?php

namespace App\Services;

use GuzzleHttp\Client;

class WhatsAppService
{
    protected $client;
    protected $apiKey;

    public function __construct()
    {
        $this->client = new Client();
        $this->apiKey = config('services.fonnte.api_key'); // Token Fonnte dari config/services.php
    }

    public function sendWhatsAppNotification($phoneNumber, $message)
    {
        if (empty($this->apiKey) || empty($phoneNumber)) {
            return false;
        }

        $response = $this->client->request('POST', 'https://api.fonnte.com/send', [
            'headers' => [
                'Authorization' => $this->apiKey,
            ],
            'form_params' => [
                'target' => $phoneNumber, // Nomor tujuan
                'message' => $message, // Pesan yang ingin dikirim
            ]
        ]);

        return $response->getStatusCode() == 200;
    }
}
