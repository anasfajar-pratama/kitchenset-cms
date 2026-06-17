<?php
namespace App\Filament\Resources;

use App\Filament\Resources\MaterialResource\Pages;

use Filament\Schemas\Schema;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;

use Filament\Resources\Resource;
use App\Models\Material;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MaterialResource extends Resource
{
    protected static ?string $model = Material::class;
    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-swatch';
    protected static ?string $navigationLabel = 'Bahan';
    protected static \UnitEnum|string|null $navigationGroup = 'Master Kalkulator';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(2)->schema([
                TextInput::make('name')->label('Nama Bahan')->required(),
                TextInput::make('price_per_m2')
                    ->label('Harga per m²')
                    ->numeric()
                    ->prefix('Rp')
                    ->required(),
                FileUpload::make('image')->label('Foto Bahan')->image()->disk('public')->directory('materials'),
                TextInput::make('sort_order')->label('Urutan')->numeric()->default(0),
                Textarea::make('description')->label('Deskripsi')->rows(3)->columnSpanFull(),
                Toggle::make('is_active')->label('Aktif')->default(true),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sort_order')->label('#')->sortable(),
                ImageColumn::make('image')->label('Foto'),
                TextColumn::make('name')->label('Nama Bahan')->searchable(),
                TextColumn::make('price_per_m2')
                    ->label('Harga/m²')
                    ->money('IDR')
                    ->sortable(),
                IconColumn::make('is_active')->label('Aktif')->boolean(),
            ])
            ->defaultSort('sort_order')
            ->actions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListMaterials::route('/'),
            'create' => Pages\CreateMaterial::route('/create'),
            'edit'   => Pages\EditMaterial::route('/{record}/edit'),
        ];
    }
}
