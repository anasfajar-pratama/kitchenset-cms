<?php
namespace App\Filament\Resources;

use App\Filament\Resources\DesignResource\Pages;

use Filament\Schemas\Schema;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;

use Filament\Resources\Resource;
use App\Models\Design;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DesignResource extends Resource
{
    protected static ?string $model = Design::class;
    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-paint-brush';
    protected static ?string $navigationLabel = 'Desain / Motif';
    protected static \UnitEnum|string|null $navigationGroup = 'Master Kalkulator';
    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(2)->schema([
                TextInput::make('name')->label('Nama Desain')->required(),
                TextInput::make('markup_percentage')
                    ->label('Persentase Markup (%)')
                    ->numeric()
                    ->suffix('%')
                    ->default(0)
                    ->required(),
                FileUpload::make('image')->label('Foto Desain')->image()->disk('public')->directory('designs'),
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
                TextColumn::make('name')->label('Nama Desain')->searchable(),
                TextColumn::make('markup_percentage')->label('Markup')->suffix('%')->sortable(),
                IconColumn::make('is_active')->label('Aktif')->boolean(),
            ])
            ->defaultSort('sort_order')
            ->actions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListDesigns::route('/'),
            'create' => Pages\CreateDesign::route('/create'),
            'edit'   => Pages\EditDesign::route('/{record}/edit'),
        ];
    }
}
