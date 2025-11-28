<?php

namespace App\Console\Commands;

use App\Services\WeatherService;
use Illuminate\Console\Command;

class FetchInitialWeatherData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'weather:fetch-initial {--cities= : Comma-separated list of cities}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch initial weather data for popular cities';

    private WeatherService $weatherService;

    public function __construct(WeatherService $weatherService)
    {
        parent::__construct();
        $this->weatherService = $weatherService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🌤️  Iniciando busca de dados meteorológicos...');

        // Get cities from option or use default popular cities
        $citiesInput = $this->option('cities');
        $cities = $citiesInput
            ? explode(',', $citiesInput)
            : $this->weatherService->getPopularCities();

        $this->info("📍 Buscando dados para " . count($cities) . " cidades...");

        $bar = $this->output->createProgressBar(count($cities));
        $bar->start();

        $successful = 0;
        $failed = 0;

        foreach ($cities as $city) {
            $city = trim($city);

            try {
                $weatherData = $this->weatherService->fetchWeatherByCity($city);

                if ($weatherData) {
                    $successful++;
                    $this->line("\n✅ {$city}: Dados obtidos com sucesso");
                } else {
                    $failed++;
                    $this->line("\n❌ {$city}: Falha ao obter dados");
                }

                // Rate limiting
                usleep(100000); // 0.1 second delay

            } catch (\Exception $e) {
                $failed++;
                $this->line("\n❌ {$city}: Erro - " . $e->getMessage());
            }

            $bar->advance();
        }

        $bar->finish();

        $this->newLine(2);
        $this->info("🎉 Processo concluído!");
        $this->table(
            ['Resultado', 'Quantidade'],
            [
                ['Sucessos', $successful],
                ['Falhas', $failed],
                ['Total', $successful + $failed]
            ]
        );

        if ($failed > 0) {
            $this->warn("⚠️  Algumas cidades falharam. Verifique sua chave da API OpenWeatherMap.");
        }

        return Command::SUCCESS;
    }
}
