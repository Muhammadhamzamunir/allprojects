<?php

namespace App\Http\Services\Rest;

use Illuminate\Support\Facades\Http;

class CountriesService
{
    public static function build()
    {
        return new self();
    }

//    protected function getData($url){
//        $curl = curl_init();
//
//        curl_setopt_array($curl, array(
//            CURLOPT_URL => $url,
//            CURLOPT_RETURNTRANSFER => true,
//            CURLOPT_HTTPHEADER => array(
//                'X-CSCAPI-KEY: UDhINEh1SVpyU1dxN085bmZkSHR0UzgzalQ1Qk9ZSG5NellQUThsQg=='
//            ),
//        ));
//
//        $response = curl_exec($curl);
//
//        curl_close($curl);
//
//        return $response;
//    }
//
//    public function getCountries(){
//        return $this->getData("https://api.countrystatecity.in/v1/countries");
//    }
//
//    public function getStatesByCountry($country){
//        return $this->getData("https://api.countrystatecity.in/v1/countries/".$country."/states");
//    }
//
//    public function getStatesByCountry($country){
//        return $this->getData("https://api.countrystatecity.in/v1/countries/".$country."/states");
//    }
}
