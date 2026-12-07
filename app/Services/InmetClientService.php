<?php

namespace App\Services;

use App\Models\Construction;
use Illuminate\Support\Facades\Http;

class InmetClientService{
    public function getForecastMunicipality(Construction $construction){
        $baseUrlForecastMunicipality = config('services.inmet.inmet_municipio_previsao_base_url');
        $ibgeCode = $construction->municipality_ibge;
        $url = $baseUrlForecastMunicipality . $ibgeCode;

        $result = Http::connectTimeout(3)
            ->timeout(15)
            ->retry(3, 100)
            ->get($url)
            ->throw();
        
        return $result;
    }

    public function getForecastSeasons(){
        $baseUrlSeasons = config('services.inmet.inmet_estacoes_base_url');

        $result = Http::connectTimeout(3)
            ->timeout(15)
            ->retry(3, 100)
            ->get($baseUrlSeasons)
            ->throw();

        return $result;
    }
}
