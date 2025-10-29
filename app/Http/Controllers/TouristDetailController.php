<?php

namespace App\Http\Controllers;

use App\Models\TouristAttraction;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class TouristDetailController extends Controller
{
    public function index($id)
    {
        $attraction = TouristAttraction::findOrFail($id);
        
        $recommendations = Cache::get("recommendations_for_attraction_{$id}");

        $facilities = $this->normalizeFacilities($attraction->facilities);

        $filteredRecommendations = $this->normalizeRecommendations($recommendations);        

        return view('tourist_attraction_details', [
            'attraction' => $attraction,
            'header' => $attraction->tourist_attraction_name,
            'hero_image' => $attraction->hero_image,
            'facilities' => $facilities,
            'recommendations' => $filteredRecommendations,
            'photos' => json_decode($attraction->tourist_attraction_photos, true) ?? [],
            'videos' => json_decode($attraction->tourist_attraction_videos, true) ?? [],
        ]);
    }

    private function normalizeFacilities($facilities)
    {
        if (is_null($facilities)) {
            return [];
        }

        if (is_array($facilities)) {
            return $facilities;
        }

        return json_decode($facilities, true) ?? [];
    }

    private function normalizeRecommendations($recommendations)
    {
        if (is_null($recommendations)) {
            return null;
        }

        $collection = collect($recommendations);
        
        $filteredRecommendations = $collection
            ->map(function ($recommendation) {
                if (is_array($recommendation) && isset($recommendation['attraction_id'])) {
                    $attraction = TouristAttraction::find($recommendation['attraction_id']);
                    
                    return [
                        'attraction' => $attraction,
                        'similarity' => $recommendation['similarity'] ?? 0
                    ];
                }
                return null;
            })
            ->filter()
            ->filter(function ($recommendation) {
                
                return $recommendation['attraction'] !== null && 
                    $recommendation['similarity'] > 0.2;
            })
            ->unique('attraction.id')
            ->sortByDesc('similarity')
            ->take(5);

        return $filteredRecommendations->isEmpty() ? null : $filteredRecommendations;
    }
}