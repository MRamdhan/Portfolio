<?php

namespace App\Filament\Resources;

use App\Filament\ContentResource;
use App\Models\Experience;
use Filament\Forms\Components\Textarea;

class ExperienceResource extends ContentResource
{
    protected static ?string $model = Experience::class;

    protected static function fields(): array
    {
        return [...parent::fields(), Textarea::make('description')->required()->maxLength(5000)->columnSpanFull()];
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageExperiences::route('/')];
    }
}
