<?php
namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;

use Filament\Schemas\Schema;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;

use Filament\Resources\Resource;
use App\Models\Post;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
// use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;
    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Blog / Artikel';
    protected static \UnitEnum|string|null $navigationGroup = 'Konten Website';
    protected static ?int $navigationSort = 7;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Konten Artikel')->columns(2)->schema([
                TextInput::make('title')
                    ->label('Judul Artikel')->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn($state, $set) => $set('slug', Str::slug($state)))
                    ->columnSpanFull(),
                TextInput::make('slug')->label('Slug')->required()->columnSpanFull(),
                Select::make('blog_category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload(),
                Select::make('status')
                    ->label('Status')
                    ->options(['draft' => 'Draft', 'published' => 'Published'])
                    ->default('draft')
                    ->required(),
                DateTimePicker::make('published_at')->label('Tanggal Publish'),
                FileUpload::make('thumbnail')->label('Thumbnail')->image()->disk('public')->directory('blog'),
                RichEditor::make('content')->label('Konten')->required()->columnSpanFull(),
            ]),
            Section::make('SEO')->columns(2)->schema([
                TextInput::make('meta_title')->label('Meta Title'),
                Textarea::make('meta_description')->label('Meta Description')->rows(3)->columnSpanFull(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('thumbnail')->label('Thumbnail'),
                TextColumn::make('title')->label('Judul')->searchable()->limit(50),
                TextColumn::make('category.name')->label('Kategori'),
                TextColumn::make('status')->label('Status')
                    ->badge()
                    ->color(fn($state) => match($state) {
                        'published' => 'success',
                        'draft' => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('published_at')->label('Tanggal')->dateTime('d M Y'),
                TextColumn::make('views')->label('Views'),
            ])
            ->filters([
                SelectFilter::make('status')->options(['draft'=>'Draft','published'=>'Published']),
                SelectFilter::make('blog_category_id')->label('Kategori')
                    ->relationship('category','name'),
            ])
            ->actions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit'   => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}
