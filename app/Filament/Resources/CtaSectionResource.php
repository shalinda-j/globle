<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CtaSectionResource\Pages;
use App\Models\CtaSection;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CtaSectionResource extends Resource
{
    protected static ?string $model = CtaSection::class;

    protected static ?string $navigationIcon = 'heroicon-o-megaphone';

    protected static ?string $navigationGroup = 'CTA Sections';

    protected static ?int $navigationSort = 1;

    protected static ?string $label = 'CTA Section';

    protected static ?string $pluralLabel = 'CTA Sections';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Call-to-Action Section')
                    ->description('Create eye-catching CTA banners for your pages')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Ready to Start Your Immigration Journey?'),
                        Forms\Components\Textarea::make('description')
                            ->rows(2)
                            ->maxLength(500)
                            ->placeholder('Contact us today for a free consultation.')
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('button_text')
                            ->maxLength(255)
                            ->placeholder('Get Free Consultation'),
                        Forms\Components\TextInput::make('button_link')
                            ->maxLength(255)
                            ->placeholder('/contact'),
                        Forms\Components\FileUpload::make('background_image')
                            ->label('Background Image')
                            ->image()
                            ->directory('cta')
                            ->imageEditor()
                            ->columnSpanFull(),
                        Forms\Components\Select::make('location')
                            ->label('Page Location')
                            ->options([
                                'default' => 'Default (All Pages)',
                                'home' => 'Homepage',
                                'about' => 'About Page',
                                'services' => 'Services Page',
                                'countries' => 'Countries Page',
                                'visas' => 'Visas Page',
                                'courses' => 'Courses Page',
                                'blog' => 'Blog Page',
                                'contact' => 'Contact Page',
                            ])
                            ->default('default')
                            ->required(),
                        Forms\Components\Toggle::make('is_active')
                            ->default(true)
                            ->required(),
                        Forms\Components\TextInput::make('sort_order')
                            ->numeric()
                            ->default(0),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->limit(30),
                Tables\Columns\TextColumn::make('button_text')
                    ->searchable()
                    ->limit(20),
                Tables\Columns\TextColumn::make('location')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->sortable(),
                Tables\Columns\TextColumn::make('sort_order')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('location')
                    ->options([
                        'default' => 'Default',
                        'home' => 'Homepage',
                        'about' => 'About',
                        'services' => 'Services',
                        'countries' => 'Countries',
                        'visas' => 'Visas',
                        'courses' => 'Courses',
                        'blog' => 'Blog',
                        'contact' => 'Contact',
                    ]),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active status'),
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
            'index' => Pages\ListCtaSections::route('/'),
            'create' => Pages\CreateCtaSection::route('/create'),
            'edit' => Pages\EditCtaSection::route('/{record}/edit'),
        ];
    }
}