<?php
namespace App\Filament\Resources\DesignResource\Pages;
use App\Filament\Resources\DesignResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
class EditDesign extends EditRecord {
    protected static string $resource = DesignResource::class;
    protected function getHeaderActions(): array { return [DeleteAction::make()]; }
}
