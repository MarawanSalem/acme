<?php

namespace App\Filament\Clusters;

use Filament\Clusters\Cluster;

class TeamManagement extends Cluster
{
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    
    protected static ?string $navigationLabel = 'Team Management';
    
    protected static ?int $navigationSort = 1;
    
    public static function getNavigationBadge(): ?string
    {
        return (string) \App\Models\Skill::active()->count();
    }
    
    public static function getNavigationBadgeColor(): ?string
    {
        return 'success';
    }
}
