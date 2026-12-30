<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class WhatsAppService
{
    /**
     * Create a new class instance.
     */
    public function send($phone, $message)
    {
        try {
            $client = new Client;

            $response = $client->request('POST', config('services.whatsapp.domain').'/api/send-message', [
                'headers' => [
                    'Authorization' => 'Bearer '.config('services.whatsapp.token'),
                    'Accept' => 'application/json',
                ],
                'json' => [
                    'phone' => $phone,
                    'message' => $message,
                ],
            ]);
        } catch (RequestException $e) {
            // kirim kembalian json

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim pesan'.$e->getMessage(),
                'response' => null,
            ]);
        }

        $responseBody = json_decode($response->getBody()->getContents());
        if (! empty($responseBody) && $responseBody->status == 'success') {
            return response()->json([
                'success' => true,
                'message' => 'Pesan berhasil dikirim',
                'response' => $responseBody,
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim pesan',
                'response' => $responseBody,
            ]);
        }
    }
}
