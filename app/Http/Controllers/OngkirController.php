<?php

namespace App\Http\Controllers;

use App\Service\OngkirService;
use Illuminate\Http\Request;

class OngkirController extends Controller
{
    protected $rajaOngkir;

    public function __construct(OngkirService $rajaOngkir)
    {
        $this->rajaOngkir = $rajaOngkir;
    }

    public function getProvinces()
    {

        return response()->json($this->rajaOngkir->getProvinces());

    }

    public function getCities(Request $request)
    {
        
        return response()->json($this->rajaOngkir->getCities($request->province_id));
    }

    public function checkOngkir(Request $request)
    {
        $result = $this->rajaOngkir->checkOngkir(
            572,
            $request->destination,
            $request->weight,
            $request->courier
        );
        // dd($result);
        return response()->json($result);
    }
}
