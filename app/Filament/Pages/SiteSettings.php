<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Notifications\Notification;

class SiteSettings extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string $view = 'filament.pages.site-settings';

    protected static ?string $slug = 'site-settings';

    protected static ?string $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 1;

    protected static ?string $title = 'Site Settings';

    public ?array $data = [];

    public function mount(): void
    {
        $settings = SiteSetting::first();

        if ($settings) {
            $this->form->fill($settings->toArray());
        } else {
            $this->form->fill([]);
        }
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('Settings')
                    ->tabs([
                        // General Settings Tab
                        Forms\Components\Tabs\Tab::make('General')
                            ->icon('heroicon-o-home')
                            ->schema([
                                Forms\Components\Section::make('Site Information')
                                    ->schema([
                                        Forms\Components\TextInput::make('site_name')
                                            ->label('Site Name')
                                            ->maxLength(255)
                                            ->placeholder('Jayalath Global'),
                                        Forms\Components\ColorPicker::make('theme_color')
                                            ->label('Theme Color')
                                            ->default('#dc2626')
                                            ->lazy(false)
                                            ->helperText('Primary color for the website'),
                                    ])->columns(2),

                                Forms\Components\Section::make('Logo & Favicon')
                                    ->schema([
                                        Forms\Components\FileUpload::make('logo')
                                            ->label('Main Logo (Dark/Color)')
                                            ->image()
                                            ->directory('settings')
                                            ->imageEditor()
                                            ->helperText('Used on light backgrounds'),
                                        Forms\Components\FileUpload::make('header_logo_white')
                                            ->label('White Logo')
                                            ->image()
                                            ->directory('settings')
                                            ->imageEditor()
                                            ->helperText('Used on dark backgrounds/header'),
                                        Forms\Components\FileUpload::make('favicon')
                                            ->label('Favicon')
                                            ->image()
                                            ->directory('settings')
                                            ->imageEditor()
                                            ->helperText('Browser tab icon (32x32 recommended)'),
                                    ])->columns(3),
                            ]),

                        // Header Settings Tab
                        Forms\Components\Tabs\Tab::make('Header')
                            ->icon('heroicon-o-bars-3')
                            ->schema([
                                Forms\Components\Section::make('Header CTA Button')
                                    ->description('Configure the Call-to-Action button in the header navigation')
                                    ->schema([
                                        Forms\Components\TextInput::make('header_cta_text')
                                            ->label('Button Text')
                                            ->maxLength(255)
                                            ->placeholder('Free Consultation'),
                                        Forms\Components\TextInput::make('header_cta_link')
                                            ->label('Button Link')
                                            ->maxLength(255)
                                            ->placeholder('#contact or /contact'),
                                    ])->columns(2),
                            ]),

                        // Footer Settings Tab
                        Forms\Components\Tabs\Tab::make('Footer')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                Forms\Components\Section::make('Footer Content')
                                    ->schema([
                                        Forms\Components\Textarea::make('footer_about')
                                            ->label('About Text')
                                            ->rows(3)
                                            ->maxLength(500)
                                            ->placeholder('Brief description of your company for the footer')
                                            ->columnSpanFull(),
                                        Forms\Components\TextInput::make('footer_copyright')
                                            ->label('Copyright Text')
                                            ->maxLength(255)
                                            ->placeholder('© 2024 Jayalath Global Workforce. All Rights Reserved.')
                                            ->helperText('Full copyright text displayed in the footer. Include the © symbol and year.')
                                            ->columnSpanFull(),
                                    ]),

                                Forms\Components\Section::make('Newsletter Section')
                                    ->schema([
                                        Forms\Components\TextInput::make('footer_newsletter_title')
                                            ->label('Newsletter Title')
                                            ->maxLength(255)
                                            ->placeholder('Subscribe to Our Newsletter'),
                                        Forms\Components\TextInput::make('footer_newsletter_subtitle')
                                            ->label('Newsletter Subtitle')
                                            ->maxLength(255)
                                            ->placeholder('Get latest updates and news'),
                                    ])->columns(2),
                            ]),

                        // Contact Settings Tab
                        Forms\Components\Tabs\Tab::make('Contact Page')
                            ->icon('heroicon-o-envelope')
                            ->schema([
                                Forms\Components\Section::make('Contact Information')
                                    ->schema([
                                        Forms\Components\TextInput::make('email')
                                            ->label('Email Address')
                                            ->email()
                                            ->maxLength(255)
                                            ->placeholder('hello@immiex.com'),
                                        Forms\Components\TextInput::make('phone')
                                            ->label('Phone Number')
                                            ->tel()
                                            ->maxLength(255)
                                            ->placeholder('+61-2 3456 7890'),
                                        Forms\Components\Textarea::make('address')
                                            ->label('Address')
                                            ->rows(2)
                                            ->maxLength(65535)
                                            ->placeholder('121 King St, Melbourne, Victoria 3000')
                                            ->columnSpanFull(),
                                    ])->columns(2),

                                Forms\Components\Section::make('Contact Form')
                                    ->schema([
                                        Forms\Components\TextInput::make('contact_form_title')
                                            ->label('Form Title')
                                            ->maxLength(255)
                                            ->placeholder('Get in Touch'),
                                        Forms\Components\Textarea::make('contact_form_subtitle')
                                            ->label('Form Subtitle')
                                            ->rows(2)
                                            ->maxLength(500)
                                            ->placeholder('Fill out the form below and we\'ll get back to you shortly.')
                                            ->columnSpanFull(),
                                    ]),

                                Forms\Components\Section::make('Google Map')
                                    ->schema([
                                        Forms\Components\Textarea::make('contact_map_embed')
                                            ->label('Google Map Embed Code')
                                            ->rows(4)
                                            ->helperText('Paste the iframe embed code from Google Maps')
                                            ->placeholder('<iframe src="https://www.google.com/maps/embed?..."></iframe>')
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        // CTA Settings Tab
                        Forms\Components\Tabs\Tab::make('CTA Section')
                            ->icon('heroicon-o-megaphone')
                            ->schema([
                                Forms\Components\Section::make('Call-to-Action Banner')
                                    ->description('This CTA section appears on various pages')
                                    ->schema([
                                        Forms\Components\Toggle::make('cta_enabled')
                                            ->label('Enable CTA Section')
                                            ->default(true)
                                            ->helperText('Show/hide the CTA section on pages'),
                                        Forms\Components\TextInput::make('cta_title')
                                            ->label('CTA Title')
                                            ->maxLength(255)
                                            ->placeholder('Ready to Start Your Immigration Journey?'),
                                        Forms\Components\Textarea::make('cta_description')
                                            ->label('CTA Description')
                                            ->rows(2)
                                            ->maxLength(500)
                                            ->placeholder('Contact us today for a free consultation.')
                                            ->columnSpanFull(),
                                        Forms\Components\TextInput::make('cta_button_text')
                                            ->label('Button Text')
                                            ->maxLength(255)
                                            ->placeholder('Get Free Consultation'),
                                        Forms\Components\TextInput::make('cta_button_link')
                                            ->label('Button Link')
                                            ->maxLength(255)
                                            ->placeholder('/contact'),
                                        Forms\Components\FileUpload::make('cta_background_image')
                                            ->label('Background Image')
                                            ->image()
                                            ->directory('cta')
                                            ->imageEditor()
                                            ->columnSpanFull(),
                                    ])->columns(2),
                            ]),

                        // About Page Tab
                        Forms\Components\Tabs\Tab::make('About Page')
                            ->icon('heroicon-o-information-circle')
                            ->schema([
                                Forms\Components\Section::make('About Page Content')
                                    ->schema([
                                        Forms\Components\TextInput::make('about_title')
                                            ->label('Page Title')
                                            ->maxLength(255)
                                            ->placeholder('About Us'),
                                        Forms\Components\TextInput::make('about_subtitle')
                                            ->label('Page Subtitle')
                                            ->maxLength(255)
                                            ->placeholder('Your Trusted Immigration Partner'),
                                        Forms\Components\RichEditor::make('about_content')
                                            ->label('Main Content')
                                            ->toolbarButtons([
                                                'bold',
                                                'italic',
                                                'underline',
                                                'bulletList',
                                                'orderedList',
                                                'link',
                                                'h2',
                                                'h3',
                                            ])
                                            ->lazy(false)
                                            ->columnSpanFull(),
                                        Forms\Components\FileUpload::make('about_image')
                                            ->label('About Image')
                                            ->image()
                                            ->directory('about')
                                            ->imageEditor(),
                                        Forms\Components\TextInput::make('about_video_url')
                                            ->label('Video URL')
                                            ->url()
                                            ->placeholder('https://www.youtube.com/watch?v=...'),
                                    ])->columns(2),

                                Forms\Components\Section::make('Professional Advisors Section')
                                    ->description('Second about section on the About page')
                                    ->schema([
                                        Forms\Components\TextInput::make('advisors_subtitle')
                                            ->label('Section Subtitle')
                                            ->maxLength(255)
                                            ->placeholder('Professional Advisors'),
                                        Forms\Components\TextInput::make('advisors_title')
                                            ->label('Section Title')
                                            ->maxLength(255)
                                            ->placeholder('We provide the best consulting services in the industry since 2009')
                                            ->columnSpanFull(),
                                        Forms\Components\RichEditor::make('advisors_content')
                                            ->label('Section Content')
                                            ->toolbarButtons([
                                                'bold',
                                                'italic',
                                                'underline',
                                                'bulletList',
                                                'orderedList',
                                                'link',
                                            ])
                                            ->lazy(false)
                                            ->columnSpanFull()
                                            ->helperText('Bullet points work best for this section'),
                                        Forms\Components\FileUpload::make('advisors_image')
                                            ->label('Section Image')
                                            ->image()
                                            ->directory('about')
                                            ->imageEditor(),
                                    ])->columns(2),
                            ]),

                        // Social Links Tab
                        Forms\Components\Tabs\Tab::make('Social Links')
                            ->icon('heroicon-o-share')
                            ->schema([
                                Forms\Components\Section::make('Social Media Links')
                                    ->schema([
                                        Forms\Components\Repeater::make('social_links')
                                            ->label('Social Media Profiles')
                                            ->schema([
                                                Forms\Components\Select::make('platform')
                                                    ->label('Platform')
                                                    ->options([
                                                        'facebook' => 'Facebook',
                                                        'twitter' => 'Twitter/X',
                                                        'instagram' => 'Instagram',
                                                        'linkedin' => 'LinkedIn',
                                                        'youtube' => 'YouTube',
                                                        'tiktok' => 'TikTok',
                                                        'pinterest' => 'Pinterest',
                                                        'whatsapp' => 'WhatsApp',
                                                    ])
                                                    ->required()
                                                    ->searchable(),
                                                Forms\Components\TextInput::make('url')
                                                    ->label('Profile URL')
                                                    ->url()
                                                    ->required()
                                                    ->placeholder('https://...'),
                                            ])
                                            ->columns(2)
                                            ->itemLabel(fn (array $state): ?string => $state['platform'] ?? null)
                                            ->collapsible()
                                            ->columnSpanFull(),
                                    ]),

                                Forms\Components\Section::make('Working Hours')
                                    ->schema([
                                        Forms\Components\Repeater::make('working_hours')
                                            ->label('Business Hours')
                                            ->schema([
                                                Forms\Components\Select::make('day')
                                                    ->label('Day')
                                                    ->options([
                                                        'Monday' => 'Monday',
                                                        'Tuesday' => 'Tuesday',
                                                        'Wednesday' => 'Wednesday',
                                                        'Thursday' => 'Thursday',
                                                        'Friday' => 'Friday',
                                                        'Saturday' => 'Saturday',
                                                        'Sunday' => 'Sunday',
                                                    ])
                                                    ->required()
                                                    ->searchable(),
                                                Forms\Components\TextInput::make('hours')
                                                    ->label('Hours')
                                                    ->required()
                                                    ->placeholder('e.g., 9:00 AM - 6:00 PM'),
                                            ])
                                            ->columns(2)
                                            ->itemLabel(fn (array $state): ?string => $state['day'] ?? null)
                                            ->collapsible()
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        // Theme Colors Tab
                        Forms\Components\Tabs\Tab::make('Theme Colors')
                            ->icon('heroicon-o-paint-brush')
                            ->schema([
                                Forms\Components\Section::make('Color Palette')
                                    ->description('Define your site\'s color scheme')
                                    ->schema([
                                        Forms\Components\ColorPicker::make('primary_color')
                                            ->label('Primary Color')
                                            ->default('#dc2626')
                                            ->lazy(false)
                                            ->helperText('Main brand color (buttons, links, accents)'),
                                        Forms\Components\ColorPicker::make('secondary_color')
                                            ->label('Secondary Color')
                                            ->default('#1e40af')
                                            ->lazy(false)
                                            ->helperText('Supporting color for variety'),
                                        Forms\Components\ColorPicker::make('accent_color')
                                            ->label('Accent Color')
                                            ->default('#f59e0b')
                                            ->lazy(false)
                                            ->helperText('Highlight color for special elements'),
                                        Forms\Components\ColorPicker::make('text_color')
                                            ->label('Body Text Color')
                                            ->default('#374151')
                                            ->lazy(false)
                                            ->helperText('Main text color'),
                                        Forms\Components\ColorPicker::make('heading_color')
                                            ->label('Heading Color')
                                            ->default('#111827')
                                            ->lazy(false)
                                            ->helperText('Color for headings'),
                                        Forms\Components\ColorPicker::make('link_color')
                                            ->label('Link Color')
                                            ->default('#dc2626')
                                            ->lazy(false)
                                            ->helperText('Color for links'),
                                        Forms\Components\ColorPicker::make('background_color')
                                            ->label('Background Color')
                                            ->default('#ffffff')
                                            ->lazy(false)
                                            ->helperText('Main background color'),
                                    ])->columns(3),
                            ]),

                        // Typography Tab
                        Forms\Components\Tabs\Tab::make('Typography')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                Forms\Components\Section::make('Font Settings')
                                    ->description('Configure typography settings')
                                    ->schema([
                                        Forms\Components\Select::make('body_font')
                                            ->label('Body Font')
                                            ->options([
                                                'Inter' => 'Inter',
                                                'Roboto' => 'Roboto',
                                                'Open Sans' => 'Open Sans',
                                                'Lato' => 'Lato',
                                                'Poppins' => 'Poppins',
                                                'Nunito' => 'Nunito',
                                                'Montserrat' => 'Montserrat',
                                            ])
                                            ->default('Inter')
                                            ->searchable(),
                                        Forms\Components\Select::make('heading_font')
                                            ->label('Heading Font')
                                            ->options([
                                                'Inter' => 'Inter',
                                                'Roboto' => 'Roboto',
                                                'Poppins' => 'Poppins',
                                                'Montserrat' => 'Montserrat',
                                                'Playfair Display' => 'Playfair Display',
                                                'Merriweather' => 'Merriweather',
                                            ])
                                            ->default('Poppins')
                                            ->searchable(),
                                        Forms\Components\TextInput::make('font_size_base')
                                            ->label('Base Font Size')
                                            ->default('16px')
                                            ->placeholder('e.g., 16px, 1rem'),
                                        Forms\Components\TextInput::make('line_height')
                                            ->label('Line Height')
                                            ->default('1.6')
                                            ->placeholder('e.g., 1.5, 1.6'),
                                    ])->columns(2),
                            ]),

                        // Layout Tab
                        Forms\Components\Tabs\Tab::make('Layout')
                            ->icon('heroicon-o-squares-2x2')
                            ->schema([
                                Forms\Components\Section::make('Layout Settings')
                                    ->description('Configure layout and spacing')
                                    ->schema([
                                        Forms\Components\TextInput::make('container_width')
                                            ->label('Container Max Width')
                                            ->default('1200px')
                                            ->placeholder('e.g., 1200px, 1400px'),
                                        Forms\Components\Select::make('border_radius')
                                            ->label('Border Radius')
                                            ->options([
                                                '0' => 'None (Sharp)',
                                                '0.25rem' => 'Small (4px)',
                                                '0.5rem' => 'Medium (8px)',
                                                '0.75rem' => 'Large (12px)',
                                                '1rem' => 'Extra Large (16px)',
                                            ])
                                            ->default('0.5rem'),
                                        Forms\Components\Select::make('button_style')
                                            ->label('Button Style')
                                            ->options([
                                                'rounded' => 'Rounded',
                                                'pill' => 'Pill',
                                                'square' => 'Square',
                                            ])
                                            ->default('rounded'),
                                        Forms\Components\Select::make('corner_style')
                                            ->label('Corner Style')
                                            ->options([
                                                'sharp' => 'Sharp Corners',
                                                'rounded' => 'Rounded Corners',
                                                'soft' => 'Soft Corners',
                                            ])
                                            ->default('rounded'),
                                    ])->columns(2),

                                Forms\Components\Section::make('Feature Toggles')
                                    ->description('Enable or disable site features')
                                    ->schema([
                                        Forms\Components\Toggle::make('enable_dark_mode')
                                            ->label('Enable Dark Mode Toggle')
                                            ->default(false),
                                        Forms\Components\Toggle::make('enable_breadcrumbs')
                                            ->label('Enable Breadcrumbs')
                                            ->default(true),
                                        Forms\Components\Toggle::make('enable_back_to_top')
                                            ->label('Enable Back to Top Button')
                                            ->default(true),
                                        Forms\Components\Toggle::make('enable_preloader')
                                            ->label('Enable Page Preloader')
                                            ->default(false),
                                    ])->columns(2),
                            ]),

                        // Custom Code Tab
                        Forms\Components\Tabs\Tab::make('Custom Code')
                            ->icon('heroicon-o-code-bracket')
                            ->schema([
                                Forms\Components\Section::make('Custom CSS & JavaScript')
                                    ->description('Add custom styles and scripts')
                                    ->schema([
                                        Forms\Components\Textarea::make('custom_css')
                                            ->label('Custom CSS')
                                            ->rows(8)
                                            ->columnSpanFull()
                                            ->helperText('Add custom CSS styles')
                                            ->placeholder('/* Your custom CSS here */'),
                                        Forms\Components\Textarea::make('custom_js')
                                            ->label('Custom JavaScript')
                                            ->rows(8)
                                            ->columnSpanFull()
                                            ->helperText('Add custom JavaScript (will be executed on page load)')
                                            ->placeholder('// Your custom JavaScript here'),
                                    ]),
                            ]),

                        // SEO Tab
                        Forms\Components\Tabs\Tab::make('SEO & Scripts')
                            ->icon('heroicon-o-code-bracket')
                            ->schema([
                                Forms\Components\Section::make('SEO Settings')
                                    ->schema([
                                        Forms\Components\Textarea::make('meta_description')
                                            ->label('Meta Description')
                                            ->rows(2)
                                            ->maxLength(160)
                                            ->helperText('Brief description for search engines (max 160 characters)')
                                            ->columnSpanFull(),
                                        Forms\Components\Textarea::make('meta_keywords')
                                            ->label('Meta Keywords')
                                            ->rows(2)
                                            ->helperText('Comma-separated keywords')
                                            ->placeholder('immigration, visa, consulting, australia, canada')
                                            ->columnSpanFull(),
                                    ]),

                                Forms\Components\Section::make('Analytics & Scripts')
                                    ->schema([
                                        Forms\Components\TextInput::make('google_analytics_id')
                                            ->label('Google Analytics ID')
                                            ->maxLength(255)
                                            ->placeholder('G-XXXXXXXXXX'),
                                        Forms\Components\Textarea::make('custom_scripts')
                                            ->label('Custom Scripts')
                                            ->rows(4)
                                            ->helperText('Add custom JavaScript or HTML scripts (e.g., chat widgets, tracking codes)')
                                            ->columnSpanFull(),
                                    ]),
                            ]),
                    ])
                    ->persistTabInQueryString()
                    ->columnSpanFull(),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $settings = SiteSetting::first();

        if ($settings) {
            $settings->update($data);
        } else {
            SiteSetting::create($data);
        }

        Notification::make()
            ->title('Settings saved successfully')
            ->success()
            ->send();
    }

    protected function getFormActions(): array
    {
        return [
            Forms\Components\Actions\Action::make('save')
                ->label('Save Settings')
                ->action('save')
                ->color('primary'),
        ];
    }
}