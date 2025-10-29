<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\PreCalculateRecommendations;
use App\Models\TouristAttraction;

class PreCalculateRecommendationsCommand extends Command
{
    protected $signature = 'recommendations:precalculate';
    protected $description = 'Pre-calculate recommendations for all attractions';

    public function handle()
    {
        $attractions = TouristAttraction::all();

        $this->info('Starting pre-calculation of recommendations...');

        $attractions->each(function ($attraction) {
            PreCalculateRecommendations::dispatch($attraction->id)
                ->onQueue('recommendations')
                ->delay(now()->addSeconds(2)); // Tambah jeda antar job
        });

        $this->info('Recommendations pre-calculation job dispatched successfully.');
    }
}