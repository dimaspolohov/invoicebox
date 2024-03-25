<?php

namespace App\Services\AirportApi\Traits;

use Illuminate\Support\Facades\Http;
use Exception;

trait ManagesToken
{
    protected static string $token = '';

    protected static string $authBaseUrl;

    protected function obtainToken()
    {
        $data = [
            'grant_type' => config('app.airports_api.grand_type'),
            'client_id' => config('app.airports_api.client_id'),
            'client_secret' => config('app.airports_api.client_secret'),
            'scope' => config('app.airports_api.scope'),
        ];

        $response = Http::asForm()->post($this->getBaseAuthUrl() . 'connect/token', $data);

        if($response->status() >= 400)
        {
            throw new Exception("Failed to obtain authorization token");
        }

        self::$token = $response['access_token'];
    }

    protected static function invalidateToken()
    {
        self::$token = '';
    }

    public function getToken()
    {
        if(!self::$token)
        {
            $this->obtainToken();
        }

        return self::$token;
    }

    protected function getBaseAuthUrl(): string
    {
        return config('app.airports_api.auth_base_url');
    }

    abstract protected function getBaseUrl(): string;
}