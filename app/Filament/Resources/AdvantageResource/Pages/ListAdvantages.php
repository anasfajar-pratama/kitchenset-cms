<?php
namespace App\Filament\Resources\AdvantageResource\Pages;
use App\Filament\Resources\AdvantageResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
class ListAdvantages extends ListRecords {
    protected static string $resource = AdvantageResource::class;
    protected function getHeaderActions(): array { return [CreateAction::make()]; }
}
