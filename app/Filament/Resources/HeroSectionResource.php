<?php

namespace App\Filament\Resources;

use App\Filament\Components\CompressedImageUpload;
use App\Filament\Resources\HeroSectionResource\Pages;
use App\Models\HeroSection;
use App\Models\HeroSlide;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HeroSectionResource extends Resource
{
    protected static ?string $model = HeroSection::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';

    protected static ?string $navigationGroup = 'Homepage';

    protected static ?int $navigationSort = 1;

    protected static ?string $label = 'Hero Section';

    protected static ?string $pluralLabel = 'Hero Section';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Hero Section Settings')
                    ->tabs([
                        // Content Tab
                        Forms\Components\Tabs\Tab::make('Content')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                Forms\Components\Section::make('Main Content')
                                    ->description('Manage the main hero banner on the homepage. Images are automatically compressed.')
                                    ->schema([
                                        Forms\Components\TextInput::make('title')
                                            ->label('Main Title')
                                            ->required()
                                            ->maxLength(255)
                                            ->placeholder('Expert Immigration & Visa Consulting'),
                                        Forms\Components\TextInput::make('subtitle')
                                            ->label('Subtitle')
                                            ->maxLength(255)
                                            ->placeholder('We help you achieve your dreams of living and working abroad'),
                                        Forms\Components\Repeater::make('points')
                                            ->label('Key Points')
                                            ->schema([
                                                Forms\Components\TextInput::make('point')
                                                    ->label('Point')
                                                    ->required(),
                                            ])
                                            ->defaultItems(4)
                                            ->reorderable()
                                            ->columnSpanFull(),
                                        CompressedImageUpload::make('background_image')
                                            ->label('Background Image')
                                            ->directory('hero')
                                            ->compressionMaxSizeKB(300)
                                            ->compressionMaxWidth(1920)
                                            ->compressionMaxHeight(1080)
                                            ->columnSpanFull()
                                            ->helperText('Images are automatically compressed. Recommended: 1920x1080px.'),
                                    ])->columns(2),

                                Forms\Components\Section::make('Form Settings')
                                    ->schema([
                                        Forms\Components\Toggle::make('form_enabled')
                                            ->label('Enable Contact Form')
                                            ->default(true)
                                            ->helperText('Show the consultation request form in the hero section'),
                                        Forms\Components\TextInput::make('button_text')
                                            ->label('Button Text')
                                            ->maxLength(255)
                                            ->placeholder('Get Started'),
                                        Forms\Components\TextInput::make('button_link')
                                            ->label('Button Link')
                                            ->maxLength(255)
                                            ->placeholder('#contact'),
                                    ])->columns(3),
                            ]),

                        // Carousel Tab
                        Forms\Components\Tabs\Tab::make('Carousel Slides')
                            ->icon('heroicon-o-square-3-stack-3d')
                            ->schema([
                                Forms\Components\Section::make('Carousel Settings')
                                    ->schema([
                                        Forms\Components\Toggle::make('carousel_enabled')
                                            ->label('Enable Carousel')
                                            ->default(false)
                                            ->helperText('Enable multiple slides that rotate automatically')
                                            ->live(),
                                        Forms\Components\TextInput::make('carousel_interval')
                                            ->label('Slide Interval (ms)')
                                            ->numeric()
                                            ->default(5000)
                                            ->minValue(1000)
                                            ->maxValue(30000)
                                            ->visible(fn (Forms\Get $get) => $get('carousel_enabled'))
                                            ->helperText('Time between slide transitions (in milliseconds)'),
                                    ])->columns(2),

                                Forms\Components\Section::make('Manage Slides')
                                    ->description('Add multiple slides for the hero carousel. The form remains static.')
                                    ->visible(fn (Forms\Get $get) => $get('carousel_enabled'))
                                    ->schema([
                                        Forms\Components\Repeater::make('slides')
                                            ->label('Carousel Slides')
                                            ->relationship('slides')
                                            ->schema([
                                                Forms\Components\TextInput::make('title')
                                                    ->label('Slide Title')
                                                    ->required()
                                                    ->maxLength(255)
                                                    ->columnSpanFull(),
                                                Forms\Components\Textarea::make('subtitle')
                                                    ->label('Subtitle')
                                                    ->rows(2)
                                                    ->columnSpanFull(),
                                                Forms\Components\Repeater::make('points')
                                                    ->label('Key Points')
                                                    ->schema([
                                                        Forms\Components\TextInput::make('point')
                                                            ->required(),
                                                    ])
                                                    ->defaultItems(3)
                                                    ->columnSpanFull(),
                                                CompressedImageUpload::make('background_image')
                                                    ->label('Background Image')
                                                    ->directory('hero/slides')
                                                    ->compressionMaxSizeKB(300)
                                                    ->compressionMaxWidth(1920)
                                                    ->compressionMaxHeight(1080)
                                                    ->columnSpanFull()
                                                    ->helperText('Auto-compressed to ~300KB.'),
                                                Forms\Components\Toggle::make('is_active')
                                                    ->label('Active')
                                                    ->default(true),
                                                Forms\Components\TextInput::make('sort_order')
                                                    ->label('Sort Order')
                                                    ->numeric()
                                                    ->default(0),
                                            ])
                                            ->orderColumn('sort_order')
                                            ->collapsible()
                                            ->cloneable()
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        // Status Tab
                        Forms\Components\Tabs\Tab::make('Status')
                            ->icon('heroicon-o-check-circle')
                            ->schema([
                                Forms\Components\Section::make('Publication')
                                    ->schema([
                                        Forms\Components\Toggle::make('is_active')
                                            ->label('Active')
                                            ->default(true)
                                            ->helperText('Only one hero section can be active at a time'),
                                    ]),
                            ]),
                    ])
                    ->persistTabInQueryString()
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->sortable(),
                Tables\Columns\ImageColumn::make('background_image')
                    ->label('Image')
                    ->circular(),
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->limit(30),
                Tables\Columns\TextColumn::make('subtitle')
                    ->limit(40)
                    ->toggleable(),
                Tables\Columns\IconColumn::make('carousel_enabled')
                    ->label('Carousel')
                    ->boolean(),
                Tables\Columns\TextColumn::make('slides_count')
                    ->label('Slides')
                    ->counts('slides'),
                Tables\Columns\IconColumn::make('form_enabled')
                    ->label('Form')
                    ->boolean(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean()
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active status'),
                Tables\Filters\TernaryFilter::make('carousel_enabled')
                    ->label('Carousel enabled'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('id', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHeroSections::route('/'),
            'create' => Pages\CreateHeroSection::route('/create'),
            'edit' => Pages\EditHeroSection::route('/{record}/edit'),
        ];
    }
}