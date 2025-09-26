<?php

namespace App\Service;

use Illuminate\Support\Facades\Http;

class OngkirService
{
    protected $baseUrl;
    protected $apiKey;

    public function __construct()
    {
        $this->baseUrl = "https://rajaongkir.komerce.id/api/v1"; // pakai starter/basic/pro sesuai akunmu
        $this->apiKey  = env("RAJAONGKIR_API_KEY");
    }

    private function request($endpoint, $method = 'GET', $params = [])
    {
       $http = Http::withHeaders([
        'key' => $this->apiKey,
        'Accept' => 'application/json',
    ]);

    if ($method === 'GET') {
        $response = $http->get($this->baseUrl . $endpoint, $params);
    } else {
        // pakai form_params (x-www-form-urlencoded)
        $response = $http->asForm()->post($this->baseUrl . $endpoint, $params);
    }

    return $response->json();
    }



    public function getProvinces()
    {
        return $this->request('/destination/province');

    }

    public function getCities($provinceId)
    {
        return $this->request("/destination/city/$provinceId", 'GET');
    }

    public function checkOngkir($origin, $destination, $weight, $courier)
    {
        return $this->request('/calculate/district/domestic-cost', 'POST', [
            'origin' => $origin,
            'destination' => $destination,
            'weight' => $weight, // dalam gram
            'courier' => $courier, // jne, tiki, pos, dll
            'price' => 'lowest'
        ]);

        
    }
}
