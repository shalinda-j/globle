<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FooterSectionResource\Pages;
use App\Models\FooterSection;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FooterSectionResource extends Resource
{
    protected static ?string $model = FooterSection::class;

    protected static ?string $navigationIcon = 'heroicon-o-window';

    protected static ?string $navigationGroup = 'Theme & Layout';

    protected static ?int $navigationSort = 3;

    protected static ?string $label = 'Footer Sections';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Footer Section Settings')
                    ->tabs([
                        // Basic Info Tab
                        Forms\Components\Tabs\Tab::make('Basic Info')
                            ->icon('heroicon-o-information-circle')
                            ->schema([
                                Forms\Components\Section::make('Section Details')
                                    ->description('Configure the basic footer section information')
                                    ->schema([
                                        Forms\Components\TextInput::make('title')
                                            ->label('Section Title')
                                            ->required()
                                            ->maxLength(255)
                                            ->placeholder('e.g., Quick Links, Contact Us'),
                                        Forms\Components\TextInput::make('slug')
                                            ->label('Slug')
                                            ->required()
                                            ->maxLength(255)
                                            ->helperText('Unique identifier for this section')
                                            ->placeholder('e.g., quick-links, contact-us'),
                                        Forms\Components\Select::make('section_type')
                                            ->label('Section Type')
                                            ->required()
                                            ->options([
                                                'links' => 'Links List',
                                                'contact' => 'Contact Info',
                                                'newsletter' => 'Newsletter',
                                                'social' => 'Social Media',
                                                'custom' => 'Custom Content',
                                                'image' => 'Image/Logo',
                                            ])
                                            ->default('links')
                                            ->live()
                                            ->helperText('Choose the type of content for this section'),
                                        Forms\Components\Toggle::make('is_active')
                                            ->label('Active')
                                            ->default(true)
                                            ->helperText('Show this section in the footer'),
                                    ])->columns(2),
                            ]),

                        // Content Tab
                        Forms\Components\Tabs\Tab::make('Content')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                Forms\Components\Section::make('Section Content')
                                    ->schema([
                                        Forms\Components\RichEditor::make('content')
                                            ->label('Content')
                                            ->columnSpanFull()
                                            ->helperText('Enter the content for this section (supports HTML)')
                                            ->visible(fn (Forms\Get $get) => in_array($get('section_type'), ['contact', 'newsletter', 'custom'])),
                                        Forms\Components\FileUpload::make('image')
                                            ->label('Image/Logo')
                                            ->image()
                                            ->directory('footer')
                                            ->visible(fn (Forms\Get $get) => $get('section_type') === 'image')
                                            ->helperText('Upload logo or image for this section'),
                                        Forms\Components\Textarea::make('links')
                                            ->label('Links (JSON)')
                                            ->rows(4)
                                            ->columnSpanFull()
                                            ->visible(fn (Forms\Get $get) => $get('section_type') === 'links')
                                            ->helperText('JSON format: [{"title":"Link Title","url":"/path","target":"_blank"}]')
                                            ->placeholder('[{"title":"Home","url":"/"},{"title":"About","url":"/about"}]'),
                                    ]),
                            ]),

                        // Layout Tab
                        Forms\Components\Tabs\Tab::make('Layout')
                            ->icon('heroicon-o-square-3-stack-3d')
                            ->schema([
                                Forms\Components\Section::make('Column Settings')
                                    ->description('Configure how this section appears in the footer grid')
                                    ->schema([
                                        Forms\Components\TextInput::make('column_order')
                                            ->label('Column Number')
                                            ->numeric()
                                            ->default(1)
                                            ->minValue(1)
                                            ->maxValue(4)
                                            ->helperText('Which footer column (1-4)'),
                                        Forms\Components\Select::make('column_width')
                                            ->label('Column Width')
                                            ->required()
                                            ->options([
                                                'col-3' => '25% (1/4)',
                                                'col-4' => '33% (1/3)',
                                                'col-6' => '50% (1/2)',
                                                'col-12' => '100% (Full)',
                                            ])
                                            ->default('col-3'),
                                        Forms\Components\TextInput::make('sort_order')
                                            ->label('Sort Order')
                                            ->numeric()
                                            ->default(0)
                                            ->helperText('Order within the column (lower appears first)'),
                                    ])->columns(3),

                                Forms\Components\Section::make('Styling')
                                    ->schema([
                                        Forms\Components\ColorPicker::make('title_color')
                                            ->label('Title Color')
                                            ->default('#ffffff')
                                            ->helperText('Color for the section title'),
                                        Forms\Components\ColorPicker::make('text_color')
                                            ->label('Text Color')
                                            ->default('#cccccc')
                                            ->helperText('Color for section content/links'),
                                    ])->columns(2),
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
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('section_type')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->colors([
                        'primary' => 'links',
                        'success' => 'contact',
                        'warning' => 'newsletter',
                        'info' => 'social',
                        'secondary' => 'custom',
                        'danger' => 'image',
                    ]),
                Tables\Columns\TextColumn::make('column_order')
                    ->label('Column')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Order')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Last Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('column_order')
            ->reorderable('sort_order')
            ->filters([
                Tables\Filters\SelectFilter::make('section_type')
                    ->options([
                        'links' => 'Links List',
                        'contact' => 'Contact Info',
                        'newsletter' => 'Newsletter',
                        'social' => 'Social Media',
                        'custom' => 'Custom Content',
                        'image' => 'Image/Logo',
                    ]),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active Status'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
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
            'index' => Pages\ListFooterSections::route('/'),
            'create' => Pages\CreateFooterSection::route('/create'),
            'edit' => Pages\EditFooterSection::route('/{record}/edit'),
        ];
    }
}
