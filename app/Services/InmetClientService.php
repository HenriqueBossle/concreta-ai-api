<?php

namespace App\Services;

use App\Models\Concreting;
use App\Models\Construction;
use Illuminate\Support\Facades\Http;

class InmetClientService{
    public function getForecastMunicipality(Construction $construction, Concreting $concreting){
        $baseUrlForecastMunicipality = config('services.inmet.inmet_municipio_previsao_base_url');
        $ibgeCode = $construction->municipality_ibge;
        $concretingDate = $concreting->date;
        $url = $baseUrlForecastMunicipality . $ibgeCode . "/" . $concretingDate->format("d/m");

        $result = Http::retry(3, 100)->get($url);
        
        return $result;
    }
}
