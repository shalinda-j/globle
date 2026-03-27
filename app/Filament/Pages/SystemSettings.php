<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Notifications\Notification;

class SystemSettings extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-server-stack';

    protected static string $view = 'filament.pages.system-settings';

    protected static ?string $slug = 'system-settings';

    protected static ?string $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 2;

    protected static ?string $title = 'System Settings';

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
                Forms\Components\Tabs::make('System Settings')
                    ->tabs([
                        // Email (SMTP) Tab
                        Forms\Components\Tabs\Tab::make('Email (SMTP)')
                            ->icon('heroicon-o-envelope')
                            ->schema([
                                Forms\Components\Section::make('SMTP Server Configuration')
                                    ->description('Configure your email server settings for sending emails from the website.')
                                    ->schema([
                                        Forms\Components\Grid::make(2)
                                            ->schema([
                                                Forms\Components\TextInput::make('smtp_host')
                                                    ->label('SMTP Host')
                                                    ->placeholder('smtp.gmail.com')
                                                    ->maxLength(255)
                                                    ->helperText('The hostname of your SMTP server.'),
                                                Forms\Components\TextInput::make('smtp_port')
                                                    ->label('SMTP Port')
                                                    ->numeric()
                                                    ->default(587)
                                                    ->helperText('Common ports: 25, 465 (SSL), 587 (TLS)'),
                                            ]),
                                        Forms\Components\Grid::make(2)
                                            ->schema([
                                                Forms\Components\TextInput::make('smtp_username')
                                                    ->label('SMTP Username')
                                                    ->maxLength(255)
                                                    ->helperText('Your SMTP authentication username.'),
                                                Forms\Components\TextInput::make('smtp_password')
                                                    ->label('SMTP Password')
                                                    ->password()
                                                    ->maxLength(255)
                                                    ->helperText('Your SMTP authentication password.'),
                                            ]),
                                        Forms\Components\Grid::make(3)
                                            ->schema([
                                                Forms\Components\Select::make('smtp_encryption')
                                                    ->label('Encryption')
                                                    ->options([
                                                        'tls' => 'TLS',
                                                        'ssl' => 'SSL',
                                                        'none' => 'None',
                                                    ])
                                                    ->default('tls'),
                                                Forms\Components\TextInput::make('smtp_from_address')
                                                    ->label('From Email Address')
                                                    ->email()
                                                    ->maxLength(255)
                                                    ->helperText('The email address shown as sender.'),
                                                Forms\Components\TextInput::make('smtp_from_name')
                                                    ->label('From Name')
                                                    ->maxLength(255)
                                                    ->helperText('The name shown as sender.'),
                                            ]),
                                    ]),
                                Forms\Components\Section::make('Notification Settings')
                                    ->schema([
                                        Forms\Components\Grid::make(2)
                                            ->schema([
                                                Forms\Components\Toggle::make('email_notifications_enabled')
                                                    ->label('Enable Email Notifications')
                                                    ->default(true)
                                                    ->helperText('Send email notifications for form submissions.'),
                                                Forms\Components\Toggle::make('sms_notifications_enabled')
                                                    ->label('Enable SMS Notifications')
                                                    ->default(false)
                                                    ->helperText('Send SMS notifications via Twilio.'),
                                            ]),
                                    ]),
                            ]),

                        // Google reCAPTCHA Tab
                        Forms\Components\Tabs\Tab::make('Google reCAPTCHA')
                            ->icon('heroicon-o-shield-check')
                            ->schema([
                                Forms\Components\Section::make('reCAPTCHA Configuration')
                                    ->description('Protect your forms from spam and abuse with Google reCAPTCHA.')
                                    ->schema([
                                        Forms\Components\Toggle::make('recaptcha_enabled')
                                            ->label('Enable Google reCAPTCHA')
                                            ->live()
                                            ->helperText('Enable reCAPTCHA protection on forms.'),
                                        Forms\Components\Grid::make(2)
                                            ->schema([
                                                Forms\Components\TextInput::make('recaptcha_site_key')
                                                    ->label('Site Key')
                                                    ->maxLength(255)
                                                    ->visible(fn ($get) => $get('recaptcha_enabled')),
                                                Forms\Components\TextInput::make('recaptcha_secret_key')
                                                    ->label('Secret Key')
                                                    ->password()
                                                    ->maxLength(255)
                                                    ->visible(fn ($get) => $get('recaptcha_enabled')),
                                            ])
                                            ->visible(fn ($get) => $get('recaptcha_enabled')),
                                        Forms\Components\Select::make('recaptcha_version')
                                            ->label('reCAPTCHA Version')
                                            ->options([
                                                'v2' => 'reCAPTCHA v2 (Checkbox)',
                                                'v3' => 'reCAPTCHA v3 (Score based)',
                                            ])
                                            ->default('v3')
                                            ->visible(fn ($get) => $get('recaptcha_enabled')),
                                    ]),
                            ]),

                        // AI Chatbot Tab
                        Forms\Components\Tabs\Tab::make('AI Chatbot')
                            ->icon('heroicon-o-chat-bubble-left-right')
                            ->schema([
                                Forms\Components\Section::make('Chatbot Configuration')
                                    ->description('Configure AI-powered chatbot for customer support.')
                                    ->schema([
                                        Forms\Components\Toggle::make('chatbot_enabled')
                                            ->label('Enable AI Chatbot')
                                            ->live()
                                            ->helperText('Display the chatbot widget on your website.'),
                                        Forms\Components\Grid::make(2)
                                            ->schema([
                                                Forms\Components\Select::make('chatbot_provider')
                                                    ->label('AI Provider')
                                                    ->options([
                                                        'openai' => 'OpenAI (ChatGPT)',
                                                        'anthropic' => 'Anthropic (Claude)',
                                                        'google' => 'Google (Gemini)',
                                                        'custom' => 'Custom API',
                                                    ])
                                                    ->visible(fn ($get) => $get('chatbot_enabled')),
                                                Forms\Components\TextInput::make('chatbot_model')
                                                    ->label('Model')
                                                    ->placeholder('gpt-4, claude-3-opus, gemini-pro')
                                                    ->maxLength(255)
                                                    ->visible(fn ($get) => $get('chatbot_enabled')),
                                            ])
                                            ->visible(fn ($get) => $get('chatbot_enabled')),
                                        Forms\Components\TextInput::make('chatbot_api_key')
                                            ->label('API Key')
                                            ->password()
                                            ->maxLength(255)
                                            ->visible(fn ($get) => $get('chatbot_enabled')),
                                        Forms\Components\Textarea::make('chatbot_welcome_message')
                                            ->label('Welcome Message')
                                            ->rows(2)
                                            ->placeholder('Hello! How can I help you today?')
                                            ->visible(fn ($get) => $get('chatbot_enabled')),
                                        Forms\Components\Textarea::make('chatbot_system_prompt')
                                            ->label('System Prompt')
                                            ->rows(3)
                                            ->placeholder('You are a helpful assistant for an immigration consulting website...')
                                            ->helperText('Instructions that define the chatbot behavior.')
                                            ->visible(fn ($get) => $get('chatbot_enabled')),
                                        Forms\Components\Grid::make(2)
                                            ->schema([
                                                Forms\Components\Select::make('chatbot_position')
                                                    ->label('Widget Position')
                                                    ->options([
                                                        'bottom-right' => 'Bottom Right',
                                                        'bottom-left' => 'Bottom Left',
                                                        'top-right' => 'Top Right',
                                                        'top-left' => 'Top Left',
                                                    ])
                                                    ->default('bottom-right')
                                                    ->visible(fn ($get) => $get('chatbot_enabled')),
                                                Forms\Components\ColorPicker::make('chatbot_color')
                                                    ->label('Theme Color')
                                                    ->default('#dc2626')
                                                    ->visible(fn ($get) => $get('chatbot_enabled')),
                                            ])
                                            ->visible(fn ($get) => $get('chatbot_enabled')),
                                    ]),
                            ]),

                        // Integrations Tab
                        Forms\Components\Tabs\Tab::make('Integrations')
                            ->icon('heroicon-o-puzzle-piece')
                            ->schema([
                                Forms\Components\Section::make('Maps & Analytics')
                                    ->schema([
                                        Forms\Components\Grid::make(2)
                                            ->schema([
                                                Forms\Components\TextInput::make('google_maps_api_key')
                                                    ->label('Google Maps API Key')
                                                    ->maxLength(255)
                                                    ->helperText('For embedding Google Maps.'),
                                                Forms\Components\TextInput::make('google_analytics_id')
                                                    ->label('Google Analytics ID')
                                                    ->placeholder('G-XXXXXXXXXX')
                                                    ->maxLength(255),
                                            ]),
                                    ]),
                                Forms\Components\Section::make('Social Media Pixels')
                                    ->schema([
                                        Forms\Components\Grid::make(2)
                                            ->schema([
                                                Forms\Components\TextInput::make('facebook_pixel_id')
                                                    ->label('Facebook Pixel ID')
                                                    ->maxLength(255),
                                                Forms\Components\TextInput::make('linkedin_partner_id')
                                                    ->label('LinkedIn Partner ID')
                                                    ->maxLength(255),
                                                Forms\Components\TextInput::make('twitter_pixel_id')
                                                    ->label('Twitter Pixel ID')
                                                    ->maxLength(255),
                                            ]),
                                    ]),
                                Forms\Components\Section::make('Webhooks & Automation')
                                    ->schema([
                                        Forms\Components\Grid::make(2)
                                            ->schema([
                                                Forms\Components\Textarea::make('zapier_webhook_url')
                                                    ->label('Zapier Webhook URL')
                                                    ->rows(1),
                                                Forms\Components\Textarea::make('slack_webhook_url')
                                                    ->label('Slack Webhook URL')
                                                    ->rows(1),
                                            ]),
                                    ]),
                                Forms\Components\Section::make('WhatsApp Business')
                                    ->schema([
                                        Forms\Components\Grid::make(2)
                                            ->schema([
                                                Forms\Components\TextInput::make('whatsapp_number')
                                                    ->label('WhatsApp Business Number')
                                                    ->maxLength(255),
                                                Forms\Components\TextInput::make('whatsapp_api_token')
                                                    ->label('WhatsApp API Token')
                                                    ->password()
                                                    ->maxLength(255),
                                            ]),
                                    ]),
                                Forms\Components\Section::make('SMS (Twilio)')
                                    ->schema([
                                        Forms\Components\Grid::make(3)
                                            ->schema([
                                                Forms\Components\TextInput::make('twilio_sid')
                                                    ->label('Twilio Account SID')
                                                    ->maxLength(255),
                                                Forms\Components\TextInput::make('twilio_token')
                                                    ->label('Twilio Auth Token')
                                                    ->password()
                                                    ->maxLength(255),
                                                Forms\Components\TextInput::make('twilio_from_number')
                                                    ->label('Twilio From Number')
                                                    ->maxLength(255),
                                            ]),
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
            ->title('System settings saved successfully!')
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