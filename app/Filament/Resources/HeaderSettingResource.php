<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HeaderSettingResource\Pages;
use App\Models\HeaderSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HeaderSettingResource extends Resource
{
    protected static ?string $model = HeaderSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-bars-3';

    protected static ?string $navigationGroup = 'Theme & Layout';

    protected static ?int $navigationSort = 2;

    protected static ?string $label = 'Header Settings';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Header Settings')
                    ->tabs([
                        // Top Bar Tab
                        Forms\Components\Tabs\Tab::make('Top Bar')
                            ->icon('heroicon-o-chevron-double-up')
                            ->schema([
                                Forms\Components\Section::make('Top Bar Settings')
                                    ->description('Configure the top strip above the main header')
                                    ->schema([
                                        Forms\Components\Toggle::make('show_top_bar')
                                            ->label('Show Top Bar')
                                            ->default(true)
                                            ->helperText('Enable/disable the top information bar'),
                                        Forms\Components\ColorPicker::make('top_bar_background')
                                            ->label('Background Color')
                                            ->default('#f5f5f5'),
                                        Forms\Components\ColorPicker::make('top_bar_text_color')
                                            ->label('Text Color')
                                            ->default('#666666'),
                                        Forms\Components\Textarea::make('top_bar_left_content')
                                            ->label('Left Content')
                                            ->rows(2)
                                            ->helperText('HTML or text for the left side')
                                            ->columnSpanFull(),
                                        Forms\Components\Textarea::make('top_bar_right_content')
                                            ->label('Right Content')
                                            ->rows(2)
                                            ->helperText('HTML or text for the right side')
                                            ->columnSpanFull(),
                                    ])->columns(3),
                            ]),

                        // Main Header Tab
                        Forms\Components\Tabs\Tab::make('Main Header')
                            ->icon('heroicon-o-bars-3')
                            ->schema([
                                Forms\Components\Section::make('Header Style')
                                    ->schema([
                                        Forms\Components\Select::make('header_style')
                                            ->label('Header Style')
                                            ->options([
                                                'standard' => 'Standard',
                                                'sticky' => 'Always Sticky',
                                                'transparent' => 'Transparent',
                                                'overlay' => 'Overlay (Hero)',
                                            ])
                                            ->default('standard'),
                                        Forms\Components\ColorPicker::make('header_background')
                                            ->label('Background Color')
                                            ->default('#ffffff'),
                                        Forms\Components\ColorPicker::make('header_text_color')
                                            ->label('Text Color')
                                            ->default('#333333'),
                                    ])->columns(3),

                                Forms\Components\Section::make('Header Behavior')
                                    ->schema([
                                        Forms\Components\Toggle::make('sticky_header')
                                            ->label('Sticky on Scroll')
                                            ->default(true),
                                        Forms\Components\Toggle::make('transparent_header')
                                            ->label('Transparent Header')
                                            ->default(false)
                                            ->helperText('Works best on pages with hero sections'),
                                        Forms\Components\Toggle::make('show_search')
                                            ->label('Show Search Icon')
                                            ->default(false),
                                    ])->columns(3),
                            ]),

                        // Logo Tab
                        Forms\Components\Tabs\Tab::make('Logo')
                            ->icon('heroicon-o-photo')
                            ->schema([
                                Forms\Components\Section::make('Logo Dimensions')
                                    ->schema([
                                        Forms\Components\TextInput::make('desktop_logo_width')
                                            ->label('Desktop Width')
                                            ->default('180px')
                                            ->helperText('e.g., 180px'),
                                        Forms\Components\TextInput::make('desktop_logo_height')
                                            ->label('Desktop Height')
                                            ->default('45px'),
                                        Forms\Components\TextInput::make('mobile_logo_width')
                                            ->label('Mobile Width')
                                            ->default('150px'),
                                        Forms\Components\TextInput::make('mobile_logo_height')
                                            ->label('Mobile Height')
                                            ->default('40px'),
                                    ])->columns(4),
                            ]),

                        // Navigation Tab
                        Forms\Components\Tabs\Tab::make('Navigation')
                            ->icon('heroicon-o-bars-4')
                            ->schema([
                                Forms\Components\Section::make('Navigation Style')
                                    ->schema([
                                        Forms\Components\Select::make('nav_style')
                                            ->label('Navigation Style')
                                            ->options([
                                                'default' => 'Default',
                                                'centered' => 'Centered',
                                                'right-aligned' => 'Right Aligned',
                                            ])
                                            ->default('default'),
                                        Forms\Components\ColorPicker::make('nav_background')
                                            ->label('Background Color (optional)'),
                                        Forms\Components\ColorPicker::make('nav_text_color')
                                            ->label('Text Color')
                                            ->default('#333333'),
                                        Forms\Components\ColorPicker::make('nav_hover_color')
                                            ->label('Hover Color')
                                            ->default('#dc2626'),
                                        Forms\Components\Toggle::make('mega_menu_enabled')
                                            ->label('Enable Mega Menu')
                                            ->default(false),
                                    ])->columns(3),

                                Forms\Components\Section::make('CTA Button')
                                    ->schema([
                                        Forms\Components\Toggle::make('show_cta_button')
                                            ->label('Show CTA Button')
                                            ->default(true),
                                        Forms\Components\Select::make('cta_button_style')
                                            ->label('Button Style')
                                            ->options([
                                                'primary' => 'Primary (Solid)',
                                                'outline' => 'Outline',
                                                'ghost' => 'Ghost',
                                            ])
                                            ->default('primary'),
                                        Forms\Components\Select::make('cta_button_size')
                                            ->label('Button Size')
                                            ->options([
                                                'small' => 'Small',
                                                'medium' => 'Medium',
                                                'large' => 'Large',
                                            ])
                                            ->default('medium'),
                                    ])->columns(3),
                            ]),

                        // Mobile Menu Tab
                        Forms\Components\Tabs\Tab::make('Mobile Menu')
                            ->icon('heroicon-o-device-phone-mobile')
                            ->schema([
                                Forms\Components\Section::make('Mobile Menu Settings')
                                    ->schema([
                                        Forms\Components\Select::make('mobile_menu_style')
                                            ->label('Menu Style')
                                            ->options([
                                                'slide' => 'Slide from Side',
                                                'dropdown' => 'Dropdown',
                                                'fullscreen' => 'Fullscreen Overlay',
                                            ])
                                            ->default('slide'),
                                        Forms\Components\ColorPicker::make('mobile_menu_background')
                                            ->label('Background Color')
                                            ->default('#1a1a1a'),
                                        Forms\Components\ColorPicker::make('mobile_menu_text_color')
                                            ->label('Text Color')
                                            ->default('#ffffff'),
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
                Tables\Columns\TextColumn::make('id')
                    ->label('ID'),
                Tables\Columns\TextColumn::make('header_style')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),
                Tables\Columns\IconColumn::make('show_top_bar')
                    ->label('Top Bar')
                    ->boolean(),
                Tables\Columns\IconColumn::make('sticky_header')
                    ->label('Sticky')
                    ->boolean(),
                Tables\Columns\IconColumn::make('show_cta_button')
                    ->label('CTA Button')
                    ->boolean(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Last Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListHeaderSettings::route('/'),
            'create' => Pages\CreateHeaderSetting::route('/create'),
            'edit' => Pages\EditHeaderSetting::route('/{record}/edit'),
        ];
    }
}