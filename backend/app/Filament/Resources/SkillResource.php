<?php

namespace App\Filament\Resources;

use App\Filament\ContentResource;
use App\Models\Skill;
use Filament\Forms\Components\Select;

class SkillResource extends ContentResource
{
    protected static ?string $model = Skill::class;

    protected static function fields(): array
    {
        $levels = ['Beginner', 'Intermediate', 'Advanced', 'Expert'];
        return [...parent::fields(), Select::make('level')->options(array_combine($levels, $levels))->required()];
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageSkills::route('/')];
    }
}
