<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PageSectionResource\Pages;
use App\Models\PageSection;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PageSectionResource extends Resource
{
    protected static ?string $model = PageSection::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-plus';

    protected static ?string $navigationGroup = 'Theme & Layout';

    protected static ?int $navigationSort = 4;

    protected static ?string $label = 'Page Sections';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Page Section Settings')
                    ->tabs([
                        // Basic Info Tab
                        Forms\Components\Tabs\Tab::make('Basic Info')
                            ->icon('heroicon-o-document')
                            ->schema([
                                Forms\Components\Section::make('Section Details')
                                    ->description('Configure the basic section information')
                                    ->schema([
                                        Forms\Components\Select::make('page_slug')
                                            ->label('Page')
                                            ->required()
                                            ->options([
                                                'home' => 'Home Page',
                                                'about' => 'About Page',
                                                'services' => 'Services Page',
                                                'contact' => 'Contact Page',
                                                'partners' => 'Partners Page',
                                                'courses' => 'Courses Page',
                                                'blog' => 'Blog Page',
                                                'faq' => 'FAQ Page',
                                            ])
                                            ->searchable()
                                            ->helperText('Which page this section belongs to'),
                                        Forms\Components\TextInput::make('section_name')
                                            ->label('Section Name')
                                            ->required()
                                            ->maxLength(255)
                                            ->placeholder('e.g., hero-section, features, cta'),
                                        Forms\Components\TextInput::make('section_title')
                                            ->label('Section Title')
                                            ->maxLength(255)
                                            ->placeholder('e.g., Our Services, Why Choose Us'),
                                        Forms\Components\TextInput::make('sort_order')
                                            ->label('Sort Order')
                                            ->numeric()
                                            ->default(0)
                                            ->helperText('Order of this section on the page'),
                                        Forms\Components\Toggle::make('is_active')
                                            ->label('Active')
                                            ->default(true)
                                            ->helperText('Show this section on the page'),
                                    ])->columns(2),
                            ]),

                        // Background Tab
                        Forms\Components\Tabs\Tab::make('Background')
                            ->icon('heroicon-o-paint-brush')
                            ->schema([
                                Forms\Components\Section::make('Background Settings')
                                    ->description('Configure the section background')
                                    ->schema([
                                        Forms\Components\Select::make('background_type')
                                            ->label('Background Type')
                                            ->required()
                                            ->options([
                                                'none' => 'None (Transparent)',
                                                'color' => 'Solid Color',
                                                'image' => 'Image',
                                                'gradient' => 'Gradient',
                                                'video' => 'Video',
                                            ])
                                            ->default('none')
                                            ->live()
                                            ->helperText('Choose the background type'),

                                        Forms\Components\ColorPicker::make('background_color')
                                            ->label('Background Color')
                                            ->visible(fn (Forms\Get $get) => $get('background_type') === 'color'),

                                        Forms\Components\FileUpload::make('background_image')
                                            ->label('Background Image')
                                            ->image()
                                            ->directory('sections')
                                            ->visible(fn (Forms\Get $get) => $get('background_type') === 'image'),

                                        Forms\Components\TextInput::make('background_gradient')
                                            ->label('Gradient CSS')
                                            ->placeholder('linear-gradient(to right, #667eea, #764ba2)')
                                            ->visible(fn (Forms\Get $get) => $get('background_type') === 'gradient')
                                            ->helperText('Enter CSS gradient value'),
                                    ])->columns(2),

                                Forms\Components\Section::make('Background Properties')
                                    ->schema([
                                        Forms\Components\Select::make('background_size')
                                            ->label('Background Size')
                                            ->required()
                                            ->options([
                                                'auto' => 'Auto',
                                                'cover' => 'Cover',
                                                'contain' => 'Contain',
                                                '100% 100%' => 'Stretch',
                                            ])
                                            ->default('cover'),
                                        Forms\Components\Select::make('background_position')
                                            ->label('Background Position')
                                            ->required()
                                            ->options([
                                                'center center' => 'Center',
                                                'top center' => 'Top Center',
                                                'bottom center' => 'Bottom Center',
                                                'left center' => 'Left',
                                                'right center' => 'Right',
                                            ])
                                            ->default('center center'),
                                        Forms\Components\Select::make('background_attachment')
                                            ->label('Background Attachment')
                                            ->required()
                                            ->options([
                                                'scroll' => 'Scroll',
                                                'fixed' => 'Fixed (Parallax)',
                                                'local' => 'Local',
                                            ])
                                            ->default('scroll'),
                                    ])->columns(3),
                            ]),

                        // Spacing Tab
                        Forms\Components\Tabs\Tab::make('Spacing')
                            ->icon('heroicon-o-arrows-pointing-out')
                            ->schema([
                                Forms\Components\Section::make('Padding')
                                    ->description('Internal spacing within the section')
                                    ->schema([
                                        Forms\Components\TextInput::make('padding_top')
                                            ->label('Padding Top')
                                            ->required()
                                            ->default('60px')
                                            ->placeholder('e.g., 60px, 4rem'),
                                        Forms\Components\TextInput::make('padding_bottom')
                                            ->label('Padding Bottom')
                                            ->required()
                                            ->default('60px')
                                            ->placeholder('e.g., 60px, 4rem'),
                                    ])->columns(2),

                                Forms\Components\Section::make('Margin')
                                    ->description('External spacing around the section')
                                    ->schema([
                                        Forms\Components\TextInput::make('margin_top')
                                            ->label('Margin Top')
                                            ->required()
                                            ->default('0')
                                            ->placeholder('e.g., 0, 20px'),
                                        Forms\Components\TextInput::make('margin_bottom')
                                            ->label('Margin Bottom')
                                            ->required()
                                            ->default('0')
                                            ->placeholder('e.g., 0, 20px'),
                                    ])->columns(2),
                            ]),

                        // Custom Tab
                        Forms\Components\Tabs\Tab::make('Custom')
                            ->icon('heroicon-o-code-bracket')
                            ->schema([
                                Forms\Components\Section::make('Custom Styling')
                                    ->schema([
                                        Forms\Components\TextInput::make('custom_class')
                                            ->label('Custom CSS Class')
                                            ->placeholder('e.g., my-custom-section, dark-theme')
                                            ->helperText('Add custom CSS classes'),
                                        Forms\Components\TextInput::make('custom_id')
                                            ->label('Custom ID')
                                            ->placeholder('e.g., hero, contact-form')
                                            ->helperText('Unique identifier for the section'),
                                        Forms\Components\Select::make('container_class')
                                            ->label('Container Type')
                                            ->required()
                                            ->options([
                                                'container' => 'Container (Fixed Width)',
                                                'container-fluid' => 'Container Fluid (Full Width)',
                                                'container-lg' => 'Container Large',
                                                'container-xl' => 'Container Extra Large',
                                                'none' => 'No Container',
                                            ])
                                            ->default('container'),
                                    ])->columns(3),

                                Forms\Components\Section::make('Custom Content')
                                    ->schema([
                                        Forms\Components\Textarea::make('custom_content')
                                            ->label('Custom HTML/Content')
                                            ->rows(5)
                                            ->columnSpanFull()
                                            ->helperText('Add custom HTML content for this section'),
                                    ]),

                                Forms\Components\Section::make('Animation')
                                    ->schema([
                                        Forms\Components\Select::make('animation_type')
                                            ->label('Animation Type')
                                            ->options([
                                                'none' => 'None',
                                                'fade-in' => 'Fade In',
                                                'slide-up' => 'Slide Up',
                                                'slide-down' => 'Slide Down',
                                                'slide-left' => 'Slide Left',
                                                'slide-right' => 'Slide Right',
                                                'zoom-in' => 'Zoom In',
                                            ])
                                            ->default('none'),
                                        Forms\Components\TextInput::make('animation_delay')
                                            ->label('Animation Delay (ms)')
                                            ->numeric()
                                            ->default(0)
                                            ->helperText('Delay before animation starts'),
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
                Tables\Columns\TextColumn::make('page_slug')
                    ->label('Page')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->sortable(),
                Tables\Columns\TextColumn::make('section_name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('section_title')
                    ->searchable()
                    ->limit(30),
                Tables\Columns\TextColumn::make('sort_order')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
                Tables\Columns\TextColumn::make('background_type')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Last Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('page_slug')
            ->reorderable('sort_order')
            ->filters([
                Tables\Filters\SelectFilter::make('page_slug')
                    ->label('Page')
                    ->options([
                        'home' => 'Home Page',
                        'about' => 'About Page',
                        'services' => 'Services Page',
                        'contact' => 'Contact Page',
                        'partners' => 'Partners Page',
                        'courses' => 'Courses Page',
                        'blog' => 'Blog Page',
                        'faq' => 'FAQ Page',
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
            'index' => Pages\ListPageSections::route('/'),
            'create' => Pages\CreatePageSection::route('/create'),
            'edit' => Pages\EditPageSection::route('/{record}/edit'),
        ];
    }
}