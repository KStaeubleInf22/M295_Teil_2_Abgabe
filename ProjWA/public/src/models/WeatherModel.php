<?php

class WeatherModel{
 public function getWeatherData($url){
     $curl = curl_init(url: $url);

    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_HTTPHEADER, ['Accept: application/json']);
   
    $response = curl_exec($curl);

    if(curl_errno($curl)){
        echo 'Error:' .curl_error($curl);
        curl_close($curl);
    } else{
        $decoded = json_decode(($response), true);
        curl_close($curl);
        return $decoded;

    }

 }


}



?>