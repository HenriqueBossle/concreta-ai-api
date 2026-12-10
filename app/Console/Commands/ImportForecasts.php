<?php

namespace App\Console\Commands;

use App\Models\Construction;
use App\Services\InmetClientService;
use Error;
use Illuminate\Console\Command;
use Symfony\Component\Console\Attribute\AsCommand;

#[AsCommand(name: 'ImportForecasts', description: 'Import forecasts from INMET Service')]

class ImportForecasts extends Command
{

    public function handle(InmetClientService $inmetClientService)
    {
        $constructions = Construction::query()
            ->whereNotNull('municipality_ibge')
            ->get()
            ->unique('municipality_ibge');

        try{
            foreach($constructions as $construction){
                $inmetClientService->getForecastMunicipality($construction);
                $this->info("Executando a importação da previsão do INMET...");
            }
        } catch(Error $e) {
            $this->info("Erro em importar previsão do INMET " . $e);
        }
        $this->info('Processo de importação finalizado.');

        return self::SUCCESS;
    }

    
}
