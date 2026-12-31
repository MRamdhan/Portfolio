<?php

namespace App\Filament\Resources;

use App\Filament\ContentResource;
use App\Models\{Project, Skill};
use Filament\Forms\Components\{TagsInput, Textarea, TextInput};

class ProjectResource extends ContentResource
{
    protected static ?string $model = Project::class;

    protected static function fields(): array
    {
        return [
            ...parent::fields(),
            Textarea::make('description')->required()->maxLength(5000)->columnSpanFull(),
            TagsInput::make('tags')->suggestions(fn () => Skill::pluck('title')->all())->required()->columnSpanFull(),
            TextInput::make('url')->label('Project / GitHub URL')->url()->rules(['url:http,https'])->maxLength(2048),
            TextInput::make('demo')->label('Live demo URL')->url()->rules(['url:http,https'])->maxLength(2048),
        ];
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageProjects::route('/')];
    }
}
