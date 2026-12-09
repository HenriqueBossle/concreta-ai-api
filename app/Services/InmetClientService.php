<?php

namespace App\Services;

use App\Models\Construction;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class InmetClientService{
    public function getForecastMunicipality(Construction $construction){
        $ibgeCode = $construction->municipality_ibge;

        return Cache::remember(
            "inmet_forecast_{$ibgeCode}", now()->addHours(3),
            function () use ($ibgeCode) {
                $baseUrlForecastMunicipality = config('services.inmet.inmet_municipio_previsao_base_url');
                $url = $baseUrlForecastMunicipality . $ibgeCode;

                return Http::connectTimeout(3)
                    ->timeout(15)
                    ->retry(3, 100)
                    ->get($url)
                    ->throw()
                    ->json();
            }
        );
            
        
        
 
    }

    public function getForecastSeasons(){
        $baseUrlSeasons = config('services.inmet.inmet_estacoes_base_url');

        return Cache::remember(
            'inmet_seasons', now()->addHours(24), 
            function () use ($baseUrlSeasons){
                return Http::connectTimeout(3)
                    ->timeout(15)
                    ->retry(3, 100)
                    ->get($baseUrlSeasons)
                    ->throw()
                    ->json();
            }
        );
    }
}
