<?php

namespace App\Console\Commands;

use App\Models\Construction;
use App\Services\InmetClientService;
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
        foreach($constructions as $construction){
            try{
                $inmetClientService->getForecastMunicipality($construction);
                $this->info("Executando a importação da previsão do INMET...");
                
            } catch(\Throwable $e) {
                $this->error("Erro no município {$construction->municipality_ibge}: " . $e->getMessage());
                report($e);
                continue;
            }
        }
        $this->info('Processo de importação finalizado.');

        return self::SUCCESS;
    }

    
}
