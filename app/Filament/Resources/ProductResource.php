<?php
namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;

use Filament\Schemas\Schema;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;

use Filament\Resources\Resource;
use App\Models\Product;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;
    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-cube';
    protected static ?string $navigationLabel = 'Produk';
    protected static \UnitEnum|string|null $navigationGroup = 'Konten Website';
    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Produk')->columns(2)->schema([
                TextInput::make('name')
                    ->label('Nama Produk')->required()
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
                    ])
                    ->searchable(),
                RichEditor::make('description')->label('Deskripsi')->columnSpanFull(),
                FileUpload::make('thumbnail')->label('Foto Utama')->image()->disk('public')->directory('products'),
                TextInput::make('sort_order')->label('Urutan')->numeric()->default(0),
                Toggle::make('is_published')->label('Publish')->default(true)->columnSpanFull(),
            ]),
            Section::make('Gallery')->schema([
                Repeater::make('images')
                    ->relationship()
                    ->label('Foto Gallery')
                    ->schema([
                        FileUpload::make('image')->label('Foto')->image()->disk('public')->directory('products/gallery')->required(),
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
                TextColumn::make('name')->label('Nama Produk')->searchable(),
                TextColumn::make('category')->label('Kategori')->badge(),
                IconColumn::make('is_published')->label('Publish')->boolean(),
            ])
            ->filters([
                SelectFilter::make('category')->label('Kategori')
                    ->options(['Minimalis'=>'Minimalis','Modern'=>'Modern','Aluminium'=>'Aluminium']),
                SelectFilter::make('is_published')->label('Status')
                    ->options([1=>'Published',0=>'Draft']),
            ])
            ->actions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit'   => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
