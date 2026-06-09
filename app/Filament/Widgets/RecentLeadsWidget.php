<?php

namespace App\Filament\Widgets;

use App\Models\Lead;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentLeadsWidget extends BaseWidget
{
    protected static ?string $heading = 'Leads Terbaru';
    protected static ?int $sort = 3;
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(Lead::query()->latest()->limit(10))
            ->columns([
                TextColumn::make('name')->label('Nama')->default('-'),
                TextColumn::make('phone')->label('Telepon')->default('-'),
                TextColumn::make('length_cm')->label('Panjang')->suffix(' cm'),
                TextColumn::make('width_cm')->label('Lebar')->suffix(' cm'),
                TextColumn::make('material_name')->label('Bahan'),
                TextColumn::make('design_name')->label('Desain'),
                TextColumn::make('estimated_price')->label('Estimasi')->money('IDR'),
                TextColumn::make('created_at')->label('Tanggal')->since(),
            ]);
    }
}
