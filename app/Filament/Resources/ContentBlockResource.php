<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContentBlockResource\Pages;
use App\Models\ContentBlock;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ContentBlockResource extends Resource
{
    protected static ?string $model = ContentBlock::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';

    protected static ?string $navigationGroup = 'Theme & Layout';

    protected static ?int $navigationSort = 5;

    protected static ?string $label = 'Content Blocks';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Content Block Settings')
                    ->tabs([
                        // Basic Info Tab
                        Forms\Components\Tabs\Tab::make('Basic Info')
                            ->icon('heroicon-o-information-circle')
                            ->schema([
                                Forms\Components\Section::make('Block Details')
                                    ->description('Configure the basic block information')
                                    ->schema([
                                        Forms\Components\TextInput::make('name')
                                            ->label('Block Name')
                                            ->required()
                                            ->maxLength(255)
                                            ->placeholder('e.g., Hero Banner, CTA Section')
                                            ->helperText('A friendly name to identify this block'),
                                        Forms\Components\TextInput::make('slug')
                                            ->label('Slug')
                                            ->required()
                                            ->maxLength(255)
                                            ->unique(ignoreRecord: true)
                                            ->helperText('Unique identifier (used in templates)')
                                            ->placeholder('e.g., hero-banner, cta-section'),
                                        Forms\Components\Textarea::make('description')
                                            ->label('Description')
                                            ->rows(2)
                                            ->columnSpanFull()
                                            ->helperText('Internal note about this block'),
                                        Forms\Components\Select::make('content_type')
                                            ->label('Content Type')
                                            ->required()
                                            ->options([
                                                'text' => 'Text/HTML',
                                                'rich-text' => 'Rich Text (WYSIWYG)',
                                                'image' => 'Image',
                                                'video' => 'Video',
                                                'banner' => 'Banner/Hero',
                                                'cta' => 'Call to Action',
                                                'testimonial' => 'Testimonial',
                                                'feature' => 'Feature Box',
                                                'custom' => 'Custom',
                                            ])
                                            ->default('text')
                                            ->live(),
                                    ])->columns(2),
                            ]),

                        // Content Tab
                        Forms\Components\Tabs\Tab::make('Content')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                Forms\Components\Section::make('Block Content')
                                    ->schema([
                                        Forms\Components\Textarea::make('content')
                                            ->label('Text/HTML Content')
                                            ->rows(6)
                                            ->columnSpanFull()
                                            ->visible(fn (Forms\Get $get) => in_array($get('content_type'), ['text', 'custom']))
                                            ->helperText('Enter HTML or plain text content'),

                                        Forms\Components\RichEditor::make('content')
                                            ->label('Rich Text Content')
                                            ->columnSpanFull()
                                            ->visible(fn (Forms\Get $get) => $get('content_type') === 'rich-text')
                                            ->toolbarButtons([
                                                'attachFiles',
                                                'blockquote',
                                                'bold',
                                                'bulletList',
                                                'codeBlock',
                                                'h2',
                                                'h3',
                                                'h4',
                                                'italic',
                                                'link',
                                                'orderedList',
                                                'redo',
                                                'strike',
                                                'underline',
                                                'undo',
                                            ]),

                                        Forms\Components\FileUpload::make('image')
                                            ->label('Image')
                                            ->image()
                                            ->directory('content-blocks')
                                            ->visible(fn (Forms\Get $get) => in_array($get('content_type'), ['image', 'banner', 'cta', 'feature']))
                                            ->helperText('Upload image for this block'),

                                        Forms\Components\FileUpload::make('image_alt')
                                            ->label('Hover/Alt Image')
                                            ->image()
                                            ->directory('content-blocks')
                                            ->visible(fn (Forms\Get $get) => $get('content_type') === 'image'),
                                    ]),
                            ]),

                        // Location Tab
                        Forms\Components\Tabs\Tab::make('Location & Display')
                            ->icon('heroicon-o-map-pin')
                            ->schema([
                                Forms\Components\Section::make('Display Location')
                                    ->description('Where and when this block should appear')
                                    ->schema([
                                        Forms\Components\Select::make('location')
                                            ->label('Location')
                                            ->required()
                                            ->options([
                                                'header' => 'Header',
                                                'before-content' => 'Before Main Content',
                                                'content-top' => 'Content Top',
                                                'content-bottom' => 'Content Bottom',
                                                'after-content' => 'After Main Content',
                                                'sidebar' => 'Sidebar',
                                                'footer' => 'Footer',
                                                'popup' => 'Popup/Modal',
                                            ])
                                            ->default('content-top')
                                            ->helperText('Where on the page this block appears'),
                                        Forms\Components\Select::make('position')
                                            ->label('Position')
                                            ->options([
                                                'top' => 'Top',
                                                'middle' => 'Middle',
                                                'bottom' => 'Bottom',
                                                'left' => 'Left',
                                                'right' => 'Right',
                                            ])
                                            ->helperText('Position within the location'),
                                        Forms\Components\Textarea::make('pages')
                                            ->label('Target Pages')
                                            ->rows(2)
                                            ->columnSpanFull()
                                            ->placeholder('home, about, services')
                                            ->helperText('Comma-separated page slugs (leave empty for all pages)'),
                                        Forms\Components\TextInput::make('sort_order')
                                            ->label('Sort Order')
                                            ->numeric()
                                            ->default(0)
                                            ->helperText('Order within the location (lower appears first)'),
                                    ])->columns(2),

                                Forms\Components\Section::make('Scheduling')
                                    ->description('Control when this block is visible')
                                    ->schema([
                                        Forms\Components\DateTimePicker::make('start_at')
                                            ->label('Start Date/Time')
                                            ->helperText('When to start showing this block (leave empty for immediate)'),
                                        Forms\Components\DateTimePicker::make('end_at')
                                            ->label('End Date/Time')
                                            ->helperText('When to stop showing this block (leave empty for indefinite)'),
                                        Forms\Components\Toggle::make('is_active')
                                            ->label('Active')
                                            ->default(true)
                                            ->helperText('Enable/disable this block'),
                                    ])->columns(2),
                            ]),

                        // Styling Tab
                        Forms\Components\Tabs\Tab::make('Styling')
                            ->icon('heroicon-o-paint-brush')
                            ->schema([
                                Forms\Components\Section::make('Custom Styling')
                                    ->schema([
                                        Forms\Components\TextInput::make('custom_class')
                                            ->label('Custom CSS Class')
                                            ->placeholder('e.g., my-block, highlight-box')
                                            ->helperText('Add custom CSS classes'),
                                        Forms\Components\TextInput::make('custom_id')
                                            ->label('Custom ID')
                                            ->placeholder('e.g., hero-block, featured-section')
                                            ->helperText('Unique identifier for the block'),
                                        Forms\Components\ColorPicker::make('background_color')
                                            ->label('Background Color')
                                            ->helperText('Background color for this block'),
                                    ])->columns(3),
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
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('slug')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Slug copied!'),
                Tables\Columns\TextColumn::make('content_type')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst(str_replace('-', ' ', $state)))
                    ->colors([
                        'primary' => 'text',
                        'success' => 'rich-text',
                        'warning' => 'image',
                        'danger' => 'video',
                        'info' => 'banner',
                        'secondary' => 'cta',
                    ]),
                Tables\Columns\TextColumn::make('location')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst(str_replace('-', ' ', $state))),
                Tables\Columns\TextColumn::make('sort_order')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
                Tables\Columns\TextColumn::make('start_at')
                    ->label('Starts')
                    ->dateTime()
                    ->sortable()
                    ->placeholder('Now'),
                Tables\Columns\TextColumn::make('end_at')
                    ->label('Ends')
                    ->dateTime()
                    ->sortable()
                    ->placeholder('Never'),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Last Updated')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('location')
            ->reorderable('sort_order')
            ->filters([
                Tables\Filters\SelectFilter::make('content_type')
                    ->label('Content Type')
                    ->options([
                        'text' => 'Text/HTML',
                        'rich-text' => 'Rich Text',
                        'image' => 'Image',
                        'video' => 'Video',
                        'banner' => 'Banner/Hero',
                        'cta' => 'Call to Action',
                        'testimonial' => 'Testimonial',
                        'feature' => 'Feature Box',
                        'custom' => 'Custom',
                    ]),
                Tables\Filters\SelectFilter::make('location')
                    ->label('Location')
                    ->options([
                        'header' => 'Header',
                        'before-content' => 'Before Main Content',
                        'content-top' => 'Content Top',
                        'content-bottom' => 'Content Bottom',
                        'after-content' => 'After Main Content',
                        'sidebar' => 'Sidebar',
                        'footer' => 'Footer',
                        'popup' => 'Popup/Modal',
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
            'index' => Pages\ListContentBlocks::route('/'),
            'create' => Pages\CreateContentBlock::route('/create'),
            'edit' => Pages\EditContentBlock::route('/{record}/edit'),
        ];
    }
}