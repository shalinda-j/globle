<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StatisticResource\Pages;
use App\Models\Country;
use App\Models\Statistic;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class StatisticResource extends Resource
{
    protected static ?string $model = Statistic::class;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationGroup = 'About Page';

    protected static ?int $navigationSort = 2;

    protected static ?string $label = 'Statistic';

    protected static ?string $pluralLabel = 'Statistics';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Statistic Details')
                    ->description('Statistics displayed on the homepage and about page (e.g., "500+ Happy Clients")')
                    ->schema([
                        Forms\Components\TextInput::make('icon')
                            ->label('Icon Class')
                            ->maxLength(255)
                            ->placeholder('flaticon-passport-1')
                            ->helperText('Enter Flaticon class name'),
                        Forms\Components\TextInput::make('number')
                            ->label('Number Value')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('500'),
                        Forms\Components\TextInput::make('suffix')
                            ->label('Suffix')
                            ->maxLength(10)
                            ->default('+')
                            ->placeholder('+ or % or K'),
                        Forms\Components\TextInput::make('label')
                            ->label('Label')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Happy Clients'),
                    ])->columns(2),

                Forms\Components\Section::make('Link (Optional)')
                    ->description('Make the statistic clickable to navigate to a specific page.')
                    ->schema([
                        Forms\Components\TextInput::make('link')
                            ->label('Link URL')
                            ->maxLength(255)
                            ->placeholder('/countries or https://...')
                            ->helperText('Internal path (e.g., /countries) or external URL'),
                        Forms\Components\Select::make('country_id')
                            ->label('Related Country')
                            ->options(Country::where('is_active', true)->pluck('name', 'id'))
                            ->searchable()
                            ->preload()
                            ->helperText('Optional: Link to a specific country'),
                    ])->columns(2),

                Forms\Components\Section::make('Status')
                    ->schema([
                        Forms\Components\TextInput::make('sort_order')
                            ->numeric()
                            ->default(0),
                        Forms\Components\Toggle::make('is_active')
                            ->default(true)
                            ->required(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('icon')
                    ->searchable(),
                Tables\Columns\TextColumn::make('number')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('suffix')
                    ->default('+'),
                Tables\Columns\TextColumn::make('label')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('country.name')
                    ->label('Country')
                    ->badge()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('link')
                    ->limit(20)
                    ->toggleable(),
                Tables\Columns\TextColumn::make('sort_order')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active status'),
                Tables\Filters\SelectFilter::make('country_id')
                    ->label('Country')
                    ->options(Country::where('is_active', true)->pluck('name', 'id')),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('sort_order');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStatistics::route('/'),
            'create' => Pages\CreateStatistic::route('/create'),
            'edit' => Pages\EditStatistic::route('/{record}/edit'),
        ];
    }
}