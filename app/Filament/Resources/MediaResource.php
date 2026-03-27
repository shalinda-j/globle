<?php

namespace App\Filament\Resources;

use App\Filament\Components\MediaUpload;
use App\Filament\Resources\MediaResource\Pages;
use App\Models\Media;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class MediaResource extends Resource
{
    protected static ?string $model = Media::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';

    protected static ?string $navigationGroup = 'Theme & Layout';

    protected static ?int $navigationSort = 6;

    protected static ?string $label = 'Media Library';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Media Settings')
                    ->tabs([
                        // File Tab
                        Forms\Components\Tabs\Tab::make('File')
                            ->icon('heroicon-o-cloud-arrow-up')
                            ->schema([
                                Forms\Components\Section::make('Upload File')
                                    ->description('Upload a new file to the media library. Images are automatically compressed to ~200KB.')
                                    ->schema([
                                        MediaUpload::make('path')
                                            ->label('File')
                                            ->required()
                                            ->directory('media')
                                            ->compressionMaxSizeKB(200)
                                            ->compressionMaxWidth(1920)
                                            ->compressionMaxHeight(1080)
                                            ->afterStateUpdated(function ($state, Forms\Set $set) {
                                                if ($state) {
                                                    // The path returned is already processed (compressed if image)
                                                    $set('original_name', $state->getClientOriginalName() ?? 'uploaded');
                                                    $set('mime_type', $state->getMimeType());

                                                    // Get extension - use webp for compressed images
                                                    $mimeType = $state->getMimeType();
                                                    if (str_starts_with($mimeType, 'image/') && $mimeType !== 'image/svg+xml') {
                                                        $set('extension', 'webp');
                                                        $set('mime_type', 'image/webp');
                                                    } else {
                                                        $set('extension', $state->getClientOriginalExtension());
                                                    }

                                                    $set('size', $state->getSize());
                                                    $set('type', self::getFileType($mimeType));

                                                    // Set default name from filename
                                                    $set('name', pathinfo($state->getClientOriginalName(), PATHINFO_FILENAME));

                                                    // Get image dimensions if it's an image
                                                    if (str_starts_with($mimeType, 'image/') && $mimeType !== 'image/svg+xml') {
                                                        try {
                                                            $manager = new ImageManager(new Driver());
                                                            $image = $manager->read($state);
                                                            $set('width', $image->width());
                                                            $set('height', $image->height());
                                                        } catch (\Exception $e) {
                                                            // Ignore dimension errors
                                                        }
                                                    }
                                                }
                                            })
                                            ->columnSpanFull(),

                                        Forms\Components\TextInput::make('name')
                                            ->label('Display Name')
                                            ->required()
                                            ->maxLength(255)
                                            ->helperText('A friendly name for this file'),

                                        Forms\Components\TextInput::make('original_name')
                                            ->label('Original Filename')
                                            ->disabled()
                                            ->dehydrated(false),

                                        Forms\Components\Hidden::make('mime_type'),
                                        Forms\Components\Hidden::make('extension'),
                                        Forms\Components\Hidden::make('size'),
                                        Forms\Components\Hidden::make('type'),
                                    ])->columns(2),
                            ]),

                        // Details Tab
                        Forms\Components\Tabs\Tab::make('Details')
                            ->icon('heroicon-o-information-circle')
                            ->schema([
                                Forms\Components\Section::make('File Information')
                                    ->schema([
                                        Forms\Components\TextInput::make('width')
                                            ->label('Width (px)')
                                            ->numeric()
                                            ->visible(fn (Forms\Get $get) => str_starts_with($get('mime_type') ?? '', 'image/')),
                                        Forms\Components\TextInput::make('height')
                                            ->label('Height (px)')
                                            ->numeric()
                                            ->visible(fn (Forms\Get $get) => str_starts_with($get('mime_type') ?? '', 'image/')),
                                        Forms\Components\TextInput::make('thumb_path')
                                            ->label('Thumbnail Path')
                                            ->helperText('Auto-generated for images'),
                                    ])->columns(3),

                                Forms\Components\Section::make('SEO & Accessibility')
                                    ->schema([
                                        Forms\Components\TextInput::make('alt_text')
                                            ->label('Alt Text')
                                            ->maxLength(255)
                                            ->helperText('Describe the image for screen readers'),
                                        Forms\Components\TextInput::make('title')
                                            ->label('Title')
                                            ->maxLength(255)
                                            ->helperText('Title attribute for the image'),
                                        Forms\Components\Textarea::make('description')
                                            ->label('Description')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                        Forms\Components\TextInput::make('caption')
                                            ->label('Caption')
                                            ->maxLength(255)
                                            ->helperText('Caption displayed below the image'),
                                    ])->columns(2),
                            ]),

                        // Organization Tab
                        Forms\Components\Tabs\Tab::make('Organization')
                            ->icon('heroicon-o-folder')
                            ->schema([
                                Forms\Components\Section::make('Organization')
                                    ->schema([
                                        Forms\Components\TextInput::make('folder')
                                            ->label('Folder')
                                            ->required()
                                            ->default('uploads')
                                            ->helperText('Folder path for organizing files'),
                                        Forms\Components\Textarea::make('tags')
                                            ->label('Tags')
                                            ->rows(2)
                                            ->columnSpanFull()
                                            ->placeholder('banner, hero, featured')
                                            ->helperText('Comma-separated tags for searching'),
                                        Forms\Components\Toggle::make('is_public')
                                            ->label('Public')
                                            ->default(true)
                                            ->helperText('Make this file publicly accessible'),
                                        Forms\Components\TextInput::make('uploaded_by')
                                            ->label('Uploaded By')
                                            ->numeric()
                                            ->disabled()
                                            ->dehydrated(false),
                                    ])->columns(2),
                            ]),
                    ])
                    ->persistTabInQueryString()
                    ->columnSpanFull(),
            ]);
    }

    protected static function getFileType(string $mimeType): string
    {
        if (str_starts_with($mimeType, 'image/')) {
            return 'image';
        }
        if (str_starts_with($mimeType, 'video/')) {
            return 'video';
        }
        if (str_starts_with($mimeType, 'audio/')) {
            return 'audio';
        }
        if ($mimeType === 'application/pdf') {
            return 'document';
        }
        return 'file';
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('path')
                    ->label('Preview')
                    ->size(60)
                    ->circular(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->colors([
                        'primary' => 'image',
                        'success' => 'video',
                        'warning' => 'audio',
                        'info' => 'document',
                        'secondary' => 'file',
                    ]),
                Tables\Columns\TextColumn::make('mime_type')
                    ->label('Type')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('size')
                    ->label('Size')
                    ->formatStateUsing(fn ($state) => self::formatFileSize($state))
                    ->sortable(),
                Tables\Columns\TextColumn::make('folder')
                    ->badge()
                    ->searchable(),
                Tables\Columns\IconColumn::make('is_public')
                    ->label('Public')
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Uploaded')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->label('File Type')
                    ->options([
                        'image' => 'Images',
                        'video' => 'Videos',
                        'audio' => 'Audio',
                        'document' => 'Documents',
                        'file' => 'Other Files',
                    ]),
                Tables\Filters\SelectFilter::make('folder')
                    ->label('Folder')
                    ->options(function () {
                        return Media::query()
                            ->distinct()
                            ->pluck('folder', 'folder')
                            ->toArray();
                    }),
                Tables\Filters\TernaryFilter::make('is_public')
                    ->label('Public Status'),
            ])
            ->actions([
                Tables\Actions\Action::make('view')
                    ->label('View')
                    ->icon('heroicon-o-eye')
                    ->url(fn (Media $record): string => Storage::url($record->path))
                    ->openUrlInNewTab(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    protected static function formatFileSize($bytes): string
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        }
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        }
        return $bytes . ' bytes';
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
            'index' => Pages\ListMedia::route('/'),
            'create' => Pages\CreateMedia::route('/create'),
            'edit' => Pages\EditMedia::route('/{record}/edit'),
        ];
    }
}