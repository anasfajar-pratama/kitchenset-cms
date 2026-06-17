<?php
namespace App\Filament\Resources;

use App\Filament\Resources\PortfolioResource\Pages;

use Filament\Schemas\Schema;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;

use Filament\Resources\Resource;
use App\Models\Portfolio;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PortfolioResource extends Resource
{
    protected static ?string $model = Portfolio::class;
    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-squares-2x2';
    protected static ?string $navigationLabel = 'Portfolio';
    protected static \UnitEnum|string|null $navigationGroup = 'Konten Website';
    protected static ?int $navigationSort = 5;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Portfolio')->columns(2)->schema([
                TextInput::make('name')
                    ->label('Nama Project')->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn($state, $set) => $set('slug', Str::slug($state)))
                    ->columnSpanFull(),
                TextInput::make('slug')->label('Slug')->required(),
                Select::make('category')
                    ->label('Kategori')
                    ->options([
                        'Minimalis' => 'Minimalis',
                        'Modern' => 'Modern',
                        'Aluminium' => 'Aluminium',
                        'Klasik' => 'Klasik',
                        'Scandinavian' => 'Scandinavian',
                        'Luxury' => 'Luxury',
                    ])
                    ->searchable(),
                TextInput::make('location')->label('Lokasi'),
                DatePicker::make('completed_at')->label('Tanggal Selesai'),
                RichEditor::make('description')->label('Deskripsi')->columnSpanFull(),
                FileUpload::make('thumbnail')->label('Foto Utama')->image()->disk('public')->directory('portfolio'),
                TextInput::make('sort_order')->label('Urutan')->numeric()->default(0),
                Toggle::make('is_published')->label('Publish')->default(true)->columnSpanFull(),
            ]),
            Section::make('Gallery Foto')->schema([
                Repeater::make('images')
                    ->relationship()
                    ->label('Foto Gallery')
                    ->schema([
                        FileUpload::make('image')->label('Foto')->image()->disk('public')->directory('portfolio/gallery')->required(),
                        TextInput::make('caption')->label('Keterangan'),
                        TextInput::make('sort_order')->label('Urutan')->numeric()->default(0),
                    ])
                    ->columns(3)
                    ->addActionLabel('Tambah Foto'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sort_order')->label('#')->sortable(),
                ImageColumn::make('thumbnail')->label('Foto'),
                TextColumn::make('name')->label('Nama Project')->searchable(),
                TextColumn::make('category')->label('Kategori')->badge(),
                TextColumn::make('location')->label('Lokasi'),
                IconColumn::make('is_published')->label('Publish')->boolean(),
            ])
            ->defaultSort('sort_order')
            ->actions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPortfolios::route('/'),
            'create' => Pages\CreatePortfolio::route('/create'),
            'edit'   => Pages\EditPortfolio::route('/{record}/edit'),
        ];
    }
}
