<?php
namespace App\Filament\Resources;

use App\Filament\Resources\SettingResource\Pages;

use Filament\Schemas\Schema;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;

use Filament\Resources\Resource;
use App\Models\Setting;
use Filament\Actions\DeleteAction;  // ← tambah ini
use Filament\Actions\EditAction;    // ← tambah ini
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class SettingResource extends Resource
{
    protected static ?string $model = Setting::class;
    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationLabel = 'Pengaturan Website';
    protected static \UnitEnum|string|null $navigationGroup = 'Pengaturan';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Identitas Perusahaan')->columns(2)->schema([
                TextInput::make('company_name')->label('Nama Perusahaan')->required(),
                TextInput::make('tagline')->label('Tagline'),
                FileUpload::make('logo')->label('Logo')->image()->disk('public')->directory('settings'),
                FileUpload::make('favicon')->label('Favicon')->image()->disk('public')->directory('settings'),
            ]),
            Section::make('Kontak')->columns(2)->schema([
                Textarea::make('address')->label('Alamat')->rows(3)->columnSpanFull(),
                TextInput::make('phone')->label('Telepon'),
                TextInput::make('whatsapp')->label('WhatsApp')->prefix('+62'),
                TextInput::make('email')->label('Email')->email(),
                Textarea::make('google_maps')->label('Embed Google Maps')->rows(3)->columnSpanFull(),
            ]),
            Section::make('Media Sosial')->columns(2)->schema([
                TextInput::make('facebook')->label('Facebook URL')->url(),
                TextInput::make('instagram')->label('Instagram URL')->url(),
                TextInput::make('youtube')->label('YouTube URL')->url(),
                TextInput::make('tiktok')->label('TikTok URL')->url(),
            ]),
            Section::make('SEO')->schema([
                Textarea::make('meta_description')->label('Meta Description')->rows(3),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('company_name')->label('Nama Perusahaan'),
                TextColumn::make('whatsapp')->label('WhatsApp'),
                TextColumn::make('email')->label('Email'),
            ])
            ->actions([EditAction::make(), DeleteAction::make()]);  // ← tambah ini
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageSettings::route('/'),
        ];
    }
}