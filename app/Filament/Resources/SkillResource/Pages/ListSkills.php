<?php

namespace App\Filament\Resources\SkillResource\Pages;

use App\Filament\Resources\SkillResource;
use App\Models\Skill;
use Filament\Actions;
use Filament\Notifications\Actions\Action as NotificationAction;
use Filament\Notifications\Notification;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ListSkills extends ListRecords
{
    protected static string $resource = SkillResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
            
            Actions\Action::make('fetchCategories')
                ->label('Fetch New Categories')
                ->icon('heroicon-o-cloud-arrow-down')
                ->color('info')
                ->action(function () {
                    try {
                        $service = app(\App\Services\PublicApiService::class);
                        $newCategories = $service->fetchAndSyncCategories();
                        
                        if (count($newCategories) > 0) {
                            Notification::make()
                                ->title('Categories Synced')
                                ->body(count($newCategories) . ' new categories have been added.')
                                ->success()
                                ->actions([
                                    NotificationAction::make('view')
                                        ->button()
                                        ->url(route('filament.admin.resources.skills.index')),
                                ])
                                ->sendToDatabase(Auth::user());
                        } else {
                            Notification::make()
                                ->title('No New Categories')
                                ->body('All categories are already up to date.')
                                ->info()
                                ->send();
                        }
                    } catch (\Exception $e) {
                        Notification::make()
                            ->title('Sync Failed')
                            ->body('Could not fetch categories from the API.')
                            ->danger()
                            ->send();
                    }
                }),
        ];
    }
    
    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All Skills')
                ->badge(Skill::count()),
            
            'active' => Tab::make('Active')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('is_active', true))
                ->badge(Skill::active()->count())
                ->badgeColor('success'),
            
            'inactive' => Tab::make('Inactive')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('is_active', false))
                ->badge(Skill::inactive()->count())
                ->badgeColor('danger'),
            
            'technical' => Tab::make('Technical')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('category', 'Technical'))
                ->badge(Skill::byCategory('Technical')->count())
                ->badgeColor('primary'),
        ];
    }
    
    protected function getHeaderWidgets(): array
    {
        return [
            SkillResource\Widgets\SkillStatsWidget::class,
        ];
    }
}
