<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * @property-read Schema $form
 */
class ManageSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?string $navigationLabel = 'Settings';

    protected static ?string $title = 'Store Settings';

    protected static ?string $slug = 'settings';

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'store_name' => Setting::getValue('store_name', 'ORVESSA'),
            'currency' => Setting::getValue('currency', 'EGP'),
            'default_locale' => Setting::getValue('default_locale', 'en'),
            'cod_enabled' => Setting::getValue('cod_enabled', '1') === '1',
            'shipping_scope' => Setting::getValue('shipping_scope', 'egypt_local'),
            'support_email' => Setting::getValue('support_email', 'hello@orvessa.com'),
            'support_phone' => Setting::getValue('support_phone', '+20 100 000 0000'),
        ]);
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema->statePath('data');
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Store')->schema([
                TextInput::make('store_name')->required(),
                TextInput::make('currency')->required()->default('EGP'),
                Select::make('default_locale')->options([
                    'en' => 'English',
                    'ar' => 'Arabic',
                ])->required(),
                Toggle::make('cod_enabled')->label('Cash on Delivery enabled')->default(true),
                TextInput::make('shipping_scope')->disabled()->default('egypt_local'),
                TextInput::make('support_email')->email(),
                TextInput::make('support_phone'),
            ])->columns(2),
        ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')
                            ->label('Save settings')
                            ->submit('save'),
                    ]),
                ]),
        ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();

        Setting::setValue('store_name', $data['store_name']);
        Setting::setValue('currency', $data['currency']);
        Setting::setValue('default_locale', $data['default_locale']);
        Setting::setValue('cod_enabled', ! empty($data['cod_enabled']));
        Setting::setValue('shipping_scope', $data['shipping_scope'] ?? 'egypt_local');
        Setting::setValue('support_email', $data['support_email'] ?? '');
        Setting::setValue('support_phone', $data['support_phone'] ?? '');

        Notification::make()->title('Settings saved')->success()->send();
    }
}
