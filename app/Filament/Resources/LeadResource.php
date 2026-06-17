<?php
namespace App\Filament\Resources;

use App\Filament\Resources\LeadResource\Pages;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;

use Filament\Resources\Resource;
use App\Models\Lead;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class LeadResource extends Resource
{
    protected static ?string $model = Lead::class;
    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-calculator';
    protected static ?string $navigationLabel = 'Leads Kalkulator';
    protected static \UnitEnum|string|null $navigationGroup = 'Laporan';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Pengunjung')->columns(2)->schema([
                TextInput::make('name')->label('Nama'),
                TextInput::make('phone')->label('Telepon / WhatsApp'),
            ]),
            Section::make('Data Kalkulator')->columns(2)->schema([
                TextInput::make('length_cm')->label('Panjang (cm)')->numeric(),
                TextInput::make('width_cm')->label('Lebar (cm)')->numeric(),
                TextInput::make('material_name')->label('Bahan'),
                TextInput::make('design_name')->label('Desain'),
                TextInput::make('estimated_price')->label('Estimasi Harga')->prefix('Rp')->numeric(),
            ]),
            Section::make('Status')->columns(2)->schema([
                Select::make('status')
                    ->label('Status Lead')
                    ->options([
                        'new'        => 'Baru',
                        'contacted'  => 'Sudah Dihubungi',
                        'deal'       => 'Deal',
                        'cancel'     => 'Batal',
                    ])
                    ->default('new'),
                Textarea::make('notes')->label('Catatan')->rows(3),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('#')->sortable(),
                TextColumn::make('name')->label('Nama')->default('-'),
                TextColumn::make('phone')->label('Telepon')->default('-'),
                TextColumn::make('length_cm')->label('Panjang')->suffix(' cm'),
                TextColumn::make('width_cm')->label('Lebar')->suffix(' cm'),
                TextColumn::make('material_name')->label('Bahan'),
                TextColumn::make('design_name')->label('Desain'),
                TextColumn::make('estimated_price')
                    ->label('Estimasi Harga')
                    ->money('IDR'),
                TextColumn::make('status')->label('Status')
                    ->badge()
                    ->color(fn($state) => match($state) {
                        'new'       => 'warning',
                        'contacted' => 'info',
                        'deal'      => 'success',
                        'cancel'    => 'danger',
                        default     => 'gray',
                    }),
                TextColumn::make('created_at')->label('Tanggal')->dateTime('d M Y H:i'),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')->options([
                    'new'=>'Baru','contacted'=>'Dihubungi','deal'=>'Deal','cancel'=>'Batal',
                ]),
            ])
            ->actions([ViewAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLeads::route('/'),
            'view'  => Pages\ViewLead::route('/{record}'),
        ];
    }
}
