<?php

namespace App\Filament\Resources;

use App\Filament\Clusters\TeamManagement;
use App\Filament\Resources\SkillResource\Pages;
use App\Models\Skill;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Support\Enums\FontWeight;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;

class SkillResource extends Resource
{
    protected static ?string $model = Skill::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    
    protected static ?string $cluster = TeamManagement::class;
    
    protected static ?string $recordTitleAttribute = 'name';
    
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Wizard::make([
                    Forms\Components\Wizard\Step::make('Basic Information')
                        ->description('Enter the skill name and category')
                        ->icon('heroicon-m-information-circle')
                        ->schema([
                            Forms\Components\TextInput::make('name')
                                ->label('Skill Name')
                                ->required()
                                ->unique(ignoreRecord: true)
                                ->maxLength(255)
                                ->placeholder('e.g., Laravel Development')
                                ->helperText('Enter a unique name for this skill'),
                            
                            Forms\Components\Select::make('category')
                                ->label('Category')
                                ->required()
                                ->options([
                                    'Technical' => 'Technical',
                                    'Soft Skills' => 'Soft Skills',
                                    'Management' => 'Management',
                                    'Design' => 'Design',
                                    'Communication' => 'Communication',
                                ])
                                ->native(false)
                                ->searchable()
                                ->live()
                                ->helperText('Select the category this skill belongs to'),
                            
                            Forms\Components\Radio::make('proficiency_level')
                                ->label('Proficiency Level')
                                ->options([
                                    1 => 'Beginner',
                                    2 => 'Elementary',
                                    3 => 'Intermediate',
                                    4 => 'Advanced',
                                    5 => 'Expert',
                                ])
                                ->inline()
                                ->inlineLabel(false)
                                ->required(fn (Get $get): bool => $get('category') === 'Technical')
                                ->visible(fn (Get $get): bool => $get('category') === 'Technical')
                                ->helperText('Rate the proficiency level for this technical skill'),
                            
                            Forms\Components\Toggle::make('is_active')
                                ->label('Active')
                                ->default(true)
                                ->inline(false)
                                ->helperText('Inactive skills won\'t appear in active listings'),
                        ])->columns(2),
                    
                    Forms\Components\Wizard\Step::make('Description & Content')
                        ->description('Add detailed information about the skill')
                        ->icon('heroicon-m-document-text')
                        ->schema([
                            Forms\Components\MarkdownEditor::make('description')
                                ->label('Description')
                                ->placeholder('Provide a detailed description of this skill...')
                                ->toolbarButtons([
                                    'bold',
                                    'bulletList',
                                    'codeBlock',
                                    'heading',
                                    'italic',
                                    'link',
                                    'orderedList',
                                    'redo',
                                    'undo',
                                ])
                                ->columnSpanFull(),
                            
                            Forms\Components\Textarea::make('notes')
                                ->label('Additional Notes')
                                ->placeholder('Add any additional notes or comments...')
                                ->rows(4)
                                ->maxLength(1000)
                                ->columnSpanFull()
                                ->extraAttributes([
                                    'x-data' => '{ charCount: $el.value.length }',
                                    'x-on:input' => 'charCount = $el.value.length',
                                ])
                                ->hint(new HtmlString('<span x-text="`${charCount}/1000 characters`"></span>'))
                                ->hintColor('gray'),
                        ]),
                    
                    Forms\Components\Wizard\Step::make('Tags & Attachments')
                        ->description('Add tags and upload relevant files')
                        ->icon('heroicon-m-paper-clip')
                        ->schema([
                            Forms\Components\Repeater::make('tags')
                                ->label('Tags')
                                ->schema([
                                    Forms\Components\TextInput::make('tag')
                                        ->label('Tag')
                                        ->required()
                                        ->maxLength(50)
                                        ->placeholder('e.g., PHP, Backend, Web')
                                        ->distinct(),
                                ])
                                ->defaultItems(0)
                                ->addActionLabel('Add Tag')
                                ->reorderable()
                                ->collapsible()
                                ->columnSpanFull()
                                ->helperText('Add relevant tags to categorize this skill'),
                            
                            Forms\Components\FileUpload::make('attachments')
                                ->label('Attachments')
                                ->multiple()
                                ->directory('skill-attachments')
                                ->downloadable()
                                ->openable()
                                ->previewable()
                                ->maxSize(5120)
                                ->acceptedFileTypes([
                                    'application/pdf',
                                    'image/*',
                                    'application/msword',
                                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                ])
                                ->columnSpanFull()
                                ->helperText('Upload relevant documents, certificates, or images (Max 5MB each)'),
                        ]),
                ])
                ->columnSpanFull()
                ->persistStepInQueryString()
                ->submitAction(new HtmlString('<button type="submit" class="fi-btn fi-btn-size-md relative grid-flow-col items-center justify-center font-semibold outline-none transition duration-75 focus-visible:ring-2 rounded-lg fi-color-custom fi-btn-color-primary fi-color-primary fi-size-md fi-btn-size-md gap-1.5 px-3 py-2 text-sm inline-grid shadow-sm bg-custom-600 text-white hover:bg-custom-500 focus-visible:ring-custom-500/50 dark:bg-custom-500 dark:hover:bg-custom-400 dark:focus-visible:ring-custom-400/50 fi-ac-action fi-ac-btn-action">Save Skill</button>')),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Skill Name')
                    ->searchable()
                    ->sortable()
                    ->weight(FontWeight::Bold)
                    ->description(fn (Skill $record): string => $record->category),
                
                Tables\Columns\TextColumn::make('category')
                    ->badge()
                    ->searchable()
                    ->sortable()
                    ->colors([
                        'primary' => 'Technical',
                        'success' => 'Soft Skills',
                        'warning' => 'Management',
                        'info' => 'Design',
                        'danger' => 'Communication',
                    ]),
                
                Tables\Columns\TextColumn::make('proficiency_level')
                    ->label('Proficiency')
                    ->sortable()
                    ->formatStateUsing(fn ($state): string => match($state) {
                        1 => '★☆☆☆☆ Beginner',
                        2 => '★★☆☆☆ Elementary',
                        3 => '★★★☆☆ Intermediate',
                        4 => '★★★★☆ Advanced',
                        5 => '★★★★★ Expert',
                        default => 'N/A',
                    })
                    ->colors([
                        'danger' => 1,
                        'warning' => 2,
                        'primary' => 3,
                        'success' => fn ($state): bool => $state >= 4,
                    ]),
                
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Status')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime('M d, Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->multiple()
                    ->options([
                        'Technical' => 'Technical',
                        'Soft Skills' => 'Soft Skills',
                        'Management' => 'Management',
                        'Design' => 'Design',
                        'Communication' => 'Communication',
                    ]),
                
                Tables\Filters\Filter::make('proficiency_level')
                    ->form([
                        Forms\Components\Select::make('min_proficiency')
                            ->label('Minimum Proficiency Level')
                            ->options([
                                1 => 'Beginner',
                                2 => 'Elementary',
                                3 => 'Intermediate',
                                4 => 'Advanced',
                                5 => 'Expert',
                            ])
                            ->native(false),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['min_proficiency'],
                            fn (Builder $query, $level): Builder => $query->where('proficiency_level', '>=', $level),
                        );
                    })
                    ->indicateUsing(function (array $data): ?string {
                        if (!$data['min_proficiency']) {
                            return null;
                        }
                        $levels = [1 => 'Beginner', 2 => 'Elementary', 3 => 'Intermediate', 4 => 'Advanced', 5 => 'Expert'];
                        return 'Proficiency: >= ' . $levels[$data['min_proficiency']];
                    }),
                
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active Status')
                    ->placeholder('All skills')
                    ->trueLabel('Active only')
                    ->falseLabel('Inactive only'),
            ])
            ->actions([
                Tables\Actions\Action::make('archive')
                    ->label('Archive')
                    ->icon('heroicon-o-archive-box')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->action(function (Skill $record) {
                        $record->archive();
                        
                        // Log the action
                        activity()
                            ->performedOn($record)
                            ->log('Skill archived');
                        
                        Notification::make()
                            ->success()
                            ->title('Skill Archived')
                            ->body("The skill '{$record->name}' has been archived.")
                            ->send();
                    })
                    ->visible(fn (Skill $record): bool => !$record->isArchived()),
                
                Tables\Actions\Action::make('toggleActive')
                    ->label(fn (Skill $record): string => $record->is_active ? 'Deactivate' : 'Activate')
                    ->icon(fn (Skill $record): string => $record->is_active ? 'heroicon-o-x-circle' : 'heroicon-o-check-circle')
                    ->color(fn (Skill $record): string => $record->is_active ? 'danger' : 'success')
                    ->action(function (Skill $record) {
                        $record->update(['is_active' => !$record->is_active]);
                        
                        Notification::make()
                            ->success()
                            ->title('Status Updated')
                            ->body("The skill '{$record->name}' has been " . ($record->is_active ? 'activated' : 'deactivated') . ".")
                            ->send();
                    }),
                
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    
                    Tables\Actions\BulkAction::make('activate')
                        ->label('Activate Selected')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(function ($records) {
                            $records->each->update(['is_active' => true]);
                            
                            Notification::make()
                                ->success()
                                ->title('Skills Activated')
                                ->body(count($records) . ' skills have been activated.')
                                ->send();
                        }),
                    
                    Tables\Actions\BulkAction::make('deactivate')
                        ->label('Deactivate Selected')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->action(function ($records) {
                            $records->each->update(['is_active' => false]);
                            
                            Notification::make()
                                ->success()
                                ->title('Skills Deactivated')
                                ->body(count($records) . ' skills have been deactivated.')
                                ->send();
                        }),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->groups([
                Tables\Grouping\Group::make('category')
                    ->label('Category')
                    ->collapsible(),
                Tables\Grouping\Group::make('proficiency_level')
                    ->label('Proficiency Level')
                    ->getTitleFromRecordUsing(fn (Skill $record): string => $record->proficiency_level_label)
                    ->collapsible(),
            ])
            ->striped();
    }
    
    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Basic Information')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('name')
                                    ->label('Skill Name')
                                    ->size(Infolists\Components\TextEntry\TextEntrySize::Large)
                                    ->weight(FontWeight::Bold),
                                
                                Infolists\Components\TextEntry::make('category')
                                    ->badge()
                                    ->color(fn (string $state): string => match($state) {
                                        'Technical' => 'primary',
                                        'Soft Skills' => 'success',
                                        'Management' => 'warning',
                                        'Design' => 'info',
                                        'Communication' => 'danger',
                                        default => 'gray',
                                    }),
                            ]),
                        
                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('proficiency_level_label')
                                    ->label('Proficiency Level')
                                    ->icon('heroicon-m-star')
                                    ->iconColor('warning'),
                                
                                Infolists\Components\IconEntry::make('is_active')
                                    ->label('Status')
                                    ->boolean()
                                    ->trueIcon('heroicon-o-check-circle')
                                    ->falseIcon('heroicon-o-x-circle')
                                    ->trueColor('success')
                                    ->falseColor('danger'),
                                
                                Infolists\Components\TextEntry::make('created_at')
                                    ->label('Created')
                                    ->dateTime('F j, Y'),
                            ]),
                    ])
                    ->icon('heroicon-m-information-circle'),
                
                Infolists\Components\Section::make('Description')
                    ->schema([
                        Infolists\Components\TextEntry::make('description')
                            ->markdown()
                            ->hiddenLabel()
                            ->placeholder('No description provided'),
                    ])
                    ->icon('heroicon-m-document-text')
                    ->collapsible(),
                
                Infolists\Components\Section::make('Tags')
                    ->schema([
                        Infolists\Components\RepeatableEntry::make('tags')
                            ->hiddenLabel()
                            ->schema([
                                Infolists\Components\TextEntry::make('tag')
                                    ->badge()
                                    ->color('primary'),
                            ])
                            ->contained(false)
                            ->columns(4),
                    ])
                    ->icon('heroicon-m-tag')
                    ->collapsible()
                    ->visible(fn ($record) => !empty($record->tags)),
                
                Infolists\Components\Section::make('Attachments')
                    ->schema([
                        Infolists\Components\TextEntry::make('attachments')
                            ->hiddenLabel()
                            ->listWithLineBreaks()
                            ->bulleted()
                            ->formatStateUsing(fn (string $state): string => basename($state))
                            ->placeholder('No attachments'),
                    ])
                    ->icon('heroicon-m-paper-clip')
                    ->collapsible()
                    ->visible(fn ($record) => !empty($record->attachments)),
                
                Infolists\Components\Section::make('Additional Notes')
                    ->schema([
                        Infolists\Components\TextEntry::make('notes')
                            ->hiddenLabel()
                            ->placeholder('No notes provided'),
                    ])
                    ->icon('heroicon-m-document-text')
                    ->collapsible()
                    ->visible(fn ($record) => !empty($record->notes)),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSkills::route('/'),
            'create' => Pages\CreateSkill::route('/create'),
            'view' => Pages\ViewSkill::route('/{record}'),
            'edit' => Pages\EditSkill::route('/{record}/edit'),
        ];
    }
    
    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }
}
