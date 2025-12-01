<?php

namespace App\Filament\Resources\SkillResource\Widgets;

use App\Models\Skill;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SkillStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $totalSkills = Skill::count();
        $activeSkills = Skill::active()->count();
        $inactiveSkills = Skill::inactive()->count();
        $technicalSkills = Skill::byCategory('Technical')->count();
        
        // Calculate average proficiency
        $avgProficiency = Skill::whereNotNull('proficiency_level')
            ->avg('proficiency_level');
        
        // Calculate proficiency distribution
        $expertSkills = Skill::where('proficiency_level', 5)->count();
        
        return [
            Stat::make('Total Skills', $totalSkills)
                ->description('All skills in the system')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('primary')
                ->chart([7, 12, 15, 18, 22, 25, $totalSkills]),
            
            Stat::make('Active Skills', $activeSkills)
                ->description(($activeSkills > 0 ? number_format(($activeSkills / $totalSkills) * 100, 1) : 0) . '% of total')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success')
                ->chart([$activeSkills, $inactiveSkills]),
            
            Stat::make('Average Proficiency', number_format($avgProficiency ?? 0, 2))
                ->description($expertSkills . ' expert-level skills')
                ->descriptionIcon('heroicon-m-star')
                ->color('warning')
                ->chart([2.5, 2.8, 3.1, 3.5, number_format($avgProficiency ?? 0, 2)]),
            
            Stat::make('Technical Skills', $technicalSkills)
                ->description(($technicalSkills > 0 ? number_format(($technicalSkills / $totalSkills) * 100, 1) : 0) . '% of total')
                ->descriptionIcon('heroicon-m-code-bracket')
                ->color('info'),
        ];
    }
}
