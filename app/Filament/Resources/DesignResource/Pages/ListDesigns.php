<?php
namespace App\Filament\Resources\DesignResource\Pages;
use App\Filament\Resources\DesignResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
class ListDesigns extends ListRecords {
    protected static string $resource = DesignResource::class;
    protected function getHeaderActions(): array { return [CreateAction::make()]; }
}
