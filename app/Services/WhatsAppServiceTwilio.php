<?php

namespace App\Services;

use Twilio\Rest\Client;

class WhatsAppServiceTwilio
{
    protected $twilio;

    public function __construct()
    {
        $this->twilio = new Client(config('services.twilio.sid'), config('services.twilio.auth_token'));
    }

    public function sendWhatsAppMessage($phoneNumber, $message)
    {
        $phoneNumber = $this->convertToInternationalFormat($phoneNumber);

        return $this->twilio->messages->create(
            'whatsapp:' . $phoneNumber,
            [
                'from' => config('services.twilio.whatsapp_from'),
                'body' => $message,
            ]
        );
    }

    private function convertToInternationalFormat($phone)
    {
        if (substr($phone, 0, 1) == '0') {
            $phone = '62' . substr($phone, 1);
        }
        return '+' . $phone;
    }
}
