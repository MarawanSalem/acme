<?php

namespace App\Filament\Resources\SkillResource\Widgets;

use App\Models\Skill;
use Filament\Widgets\ChartWidget;

class SkillCategoryChart extends ChartWidget
{
    protected static ?string $heading = 'Skills by Category';
    
    protected static ?int $sort = 2;
    
    protected static ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $categories = Skill::selectRaw('category, count(*) as count')
            ->groupBy('category')
            ->pluck('count', 'category')
            ->toArray();
        
        return [
            'datasets' => [
                [
                    'label' => 'Skills',
                    'data' => array_values($categories),
                    'backgroundColor' => [
                        'rgb(59, 130, 246)',  // Blue
                        'rgb(34, 197, 94)',   // Green
                        'rgb(251, 146, 60)',  // Orange
                        'rgb(139, 92, 246)',  // Purple
                        'rgb(239, 68, 68)',   // Red
                    ],
                ],
            ],
            'labels' => array_keys($categories),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
