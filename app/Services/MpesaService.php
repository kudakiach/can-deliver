<?php
namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class MpesaService
{
    private function baseUrl(): string
    {
        return config('services.mpesa.environment') === 'production'
            ? 'https://api.safaricom.co.ke'
            : 'https://sandbox.safaricom.co.ke';
    }

    private function accessToken(): string
    {
        return Cache::remember('mpesa_access_token', 3500, function () {

            $response = Http::withBasicAuth(
                config('services.mpesa.consumer_key'),
                config('services.mpesa.consumer_secret')
            )->get(
                $this->baseUrl() . '/oauth/v1/generate',
                ['grant_type' => 'client_credentials']
            );

            $response->throw();

            $token = $response->json('access_token');

            if (!$token) {
                throw new RuntimeException('Unable to obtain M-Pesa access token.');
            }

            return $token;
        });
    }

    public function stkPush(
        string $phone,
        int $amount,
        string $accountReference,
        string $description
    ): array {
        $shortcode = config('services.mpesa.shortcode');
        $passkey = config('services.mpesa.passkey');

        $timestamp = now()->format('YmdHis');

        $password = base64_encode(
            $shortcode . $passkey . $timestamp
        );

        $phone = $this->formatPhoneNumber($phone);

        $response = Http::withToken($this->accessToken())
            ->acceptJson()
            ->post(
                $this->baseUrl() . '/mpesa/stkpush/v1/processrequest',
                [
                    'BusinessShortCode' => $shortcode,
                    'Password' => $password,
                    'Timestamp' => $timestamp,
                    'TransactionType' => 'CustomerPayBillOnline',
                    'Amount' => $amount,
                    'PartyA' => $phone,
                    'PartyB' => $shortcode,
                    'PhoneNumber' => $phone,
                    'CallBackURL' => config('services.mpesa.callback_url'),
                    'AccountReference' => Str::limit($accountReference, 12, ''),
                    'TransactionDesc' => Str::limit($description, 13, ''),
                ]
            );

        $response->throw();

        return $response->json();
    }

    private function formatPhoneNumber(string $phone): string
    {
        $phone = preg_replace('/\D/', '', $phone);

        if (str_starts_with($phone, '0')) {
            $phone = '254' . substr($phone, 1);
        } elseif (str_starts_with($phone, '7') ||
                  str_starts_with($phone, '1')) {
            $phone = '254' . $phone;
        }

        if (!preg_match('/^254[17]\d{8}$/', $phone)) {
            throw new RuntimeException('Invalid Kenyan M-Pesa phone number.');
        }

        return $phone;
    }
}