<?php

use App\Services\PublicApiService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    $this->service = new PublicApiService();
});

test('fetchEntries returns array of entries on success', function () {
    Http::fake([
        'https://api.publicapis.org/entries' => Http::response([
            'entries' => [
                ['API' => 'Test API 1', 'Category' => 'Technology'],
                ['API' => 'Test API 2', 'Category' => 'Science'],
            ],
        ], 200),
    ]);
    
    $entries = $this->service->fetchEntries();
    
    expect($entries)->toBeArray();
    expect($entries)->toHaveCount(2);
    expect($entries[0])->toHaveKey('Category');
});

test('fetchEntries returns empty array on failure', function () {
    Http::fake([
        'https://api.publicapis.org/entries' => Http::response([], 500),
    ]);
    
    $entries = $this->service->fetchEntries();
    
    expect($entries)->toBeArray();
    expect($entries)->toBeEmpty();
});

test('extractCategories caches results', function () {
    Cache::shouldReceive('remember')
        ->once()
        ->with('public_api_categories', 3600, \Closure::class)
        ->andReturn(['Technology', 'Science', 'Education']);
    
    $categories = $this->service->extractCategories();
    
    expect($categories)->toBeArray();
    expect($categories)->toContain('Technology');
});

test('extractCategories returns unique sorted categories', function () {
    Http::fake([
        'https://api.publicapis.org/entries' => Http::response([
            'entries' => [
                ['Category' => 'Technology'],
                ['Category' => 'Science'],
                ['Category' => 'Technology'], // Duplicate
                ['Category' => 'Education'],
            ],
        ], 200),
    ]);
    
    Cache::flush();
    $categories = $this->service->extractCategories();
    
    expect($categories)->toBeArray();
    expect(count($categories))->toBe(3); // Should have 3 unique categories
    expect($categories)->toContain('Technology');
    expect($categories)->toContain('Science');
    expect($categories)->toContain('Education');
});

test('getDiscoveredCategories retrieves from cache', function () {
    Cache::put('discovered_categories', ['API Category 1', 'API Category 2'], 3600);
    
    $discovered = $this->service->getDiscoveredCategories();
    
    expect($discovered)->toBeArray();
    expect($discovered)->toContain('API Category 1');
    expect($discovered)->toContain('API Category 2');
});

test('getDiscoveredCategories returns empty array when cache is empty', function () {
    Cache::forget('discovered_categories');
    
    $discovered = $this->service->getDiscoveredCategories();
    
    expect($discovered)->toBeArray();
    expect($discovered)->toBeEmpty();
});

