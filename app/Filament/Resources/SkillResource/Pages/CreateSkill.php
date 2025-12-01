<?php

namespace App\Filament\Resources\SkillResource\Pages;

use App\Filament\Resources\SkillResource;
use Filament\Notifications\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateSkill extends CreateRecord
{
    protected static string $resource = SkillResource::class;
    
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
    
    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Skill Created')
            ->body("The skill '{$this->record->name}' has been created successfully.")
            ->actions([
                Action::make('view')
                    ->button()
                    ->url(fn (): string => SkillResource::getUrl('view', ['record' => $this->record])),
            ])
            ->sendToDatabase(Auth::user());
    }
}
