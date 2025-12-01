<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PublicApiService
{
    /**
     * Base URL for the public API.
     */
    protected string $baseUrl = 'https://api.publicapis.org';
    
    /**
     * Fetch entries from the public API.
     *
     * @return array
     */
    public function fetchEntries(): array
    {
        try {
            $response = Http::timeout(10)
                ->get("{$this->baseUrl}/entries");
            
            if ($response->successful()) {
                return $response->json()['entries'] ?? [];
            }
            
            Log::warning('Failed to fetch API entries', [
                'status' => $response->status(),
            ]);
            
            return [];
        } catch (\Exception $e) {
            Log::error('API fetch error', [
                'message' => $e->getMessage(),
            ]);
            
            return [];
        }
    }
    
    /**
     * Extract unique categories from API entries.
     *
     * @return array
     */
    public function extractCategories(): array
    {
        // Cache the categories for 1 hour to reduce API calls
        return Cache::remember('public_api_categories', 3600, function () {
            $entries = $this->fetchEntries();
            
            if (empty($entries)) {
                return [];
            }
            
            $categories = collect($entries)
                ->pluck('Category')
                ->unique()
                ->filter()
                ->sort()
                ->values()
                ->toArray();
            
            return $categories;
        });
    }
    
    /**
     * Fetch and sync new categories that don't exist in our skill categories.
     * Returns array of new categories that were discovered.
     *
     * @return array
     */
    public function fetchAndSyncCategories(): array
    {
        $apiCategories = $this->extractCategories();
        
        if (empty($apiCategories)) {
            return [];
        }
        
        // Get existing skill categories from the database
        $existingCategories = \App\Models\Skill::distinct()
            ->pluck('category')
            ->toArray();
        
        // Find new categories not yet in our system
        $newCategories = array_diff($apiCategories, $existingCategories);
        
        // Store discovered categories in cache for reference
        if (!empty($newCategories)) {
            $discoveredCategories = Cache::get('discovered_categories', []);
            $discoveredCategories = array_merge($discoveredCategories, $newCategories);
            Cache::put('discovered_categories', array_unique($discoveredCategories), now()->addDays(7));
            
            Log::info('New skill categories discovered', [
                'count' => count($newCategories),
                'categories' => $newCategories,
            ]);
        }
        
        return array_values($newCategories);
    }
    
    /**
     * Get all discovered categories from cache.
     *
     * @return array
     */
    public function getDiscoveredCategories(): array
    {
        return Cache::get('discovered_categories', []);
    }
    
    /**
     * Get combined list of existing and discovered categories.
     *
     * @return array
     */
    public function getAllAvailableCategories(): array
    {
        $existing = \App\Models\Skill::distinct()
            ->pluck('category')
            ->toArray();
        
        $discovered = $this->getDiscoveredCategories();
        
        return array_unique(array_merge($existing, $discovered));
    }
}
