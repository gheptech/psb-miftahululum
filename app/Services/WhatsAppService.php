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
        $this->apiKey = env('FONNTE_API_KEY'); // Ganti dengan token yang Anda dapatkan dari Fonnte atau simpan di .env
    }

    public function sendWhatsAppNotification($phoneNumber, $message)
    {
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
