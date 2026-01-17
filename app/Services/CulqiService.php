<?php

namespace App\Services;

use Culqi\Culqi;
use Exception;

class CulqiService
{
    protected Culqi $culqi;

    public function __construct()
    {
        $this->culqi = new Culqi([
            'api_key' => config('services.culqi.private_key'),
        ]);
    }

  
        
      public function createCharge(array $payload): array
{
    $response = $this->culqi->Charges->create($payload);

    return is_string($response)
        ? json_decode($response, true)
        : (array) $response;

if (isset($response['object']) && $response['object'] === 'error') {
    throw new Exception(json_encode($response));
}

    }




}