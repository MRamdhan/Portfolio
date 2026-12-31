<?php

namespace App\Filament;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

abstract class ContentPage extends ManageRecords
{
    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
