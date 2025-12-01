<?php

namespace App\Filament\Resources\SkillResource\Widgets;

use App\Models\Skill;
use Filament\Widgets\ChartWidget;

class ProficiencyDistributionChart extends ChartWidget
{
    protected static ?string $heading = 'Proficiency Level Distribution';
    
    protected static ?int $sort = 3;
    
    protected static ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $proficiencyLevels = [
            1 => 'Beginner',
            2 => 'Elementary',
            3 => 'Intermediate',
            4 => 'Advanced',
            5 => 'Expert',
        ];
        
        $distribution = [];
        foreach ($proficiencyLevels as $level => $label) {
            $distribution[$label] = Skill::where('proficiency_level', $level)->count();
        }
        
        return [
            'datasets' => [
                [
                    'label' => 'Number of Skills',
                    'data' => array_values($distribution),
                    'backgroundColor' => [
                        'rgba(239, 68, 68, 0.5)',   // Red for Beginner
                        'rgba(251, 146, 60, 0.5)',  // Orange for Elementary
                        'rgba(59, 130, 246, 0.5)',  // Blue for Intermediate
                        'rgba(34, 197, 94, 0.5)',   // Green for Advanced
                        'rgba(168, 85, 247, 0.5)',  // Purple for Expert
                    ],
                    'borderColor' => [
                        'rgb(239, 68, 68)',
                        'rgb(251, 146, 60)',
                        'rgb(59, 130, 246)',
                        'rgb(34, 197, 94)',
                        'rgb(168, 85, 247)',
                    ],
                    'borderWidth' => 2,
                ],
            ],
            'labels' => array_keys($distribution),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
    
    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'precision' => 0,
                    ],
                ],
            ],
        ];
    }
}
