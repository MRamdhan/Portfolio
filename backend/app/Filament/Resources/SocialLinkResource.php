<?php

namespace App\Filament\Resources;

use App\Filament\ContentResource;
use App\Models\SocialLink;
use Filament\Forms\Components\{Select, TextInput};

class SocialLinkResource extends ContentResource
{
    protected static ?string $model = SocialLink::class;

    protected static function fields(): array
    {
        return [
            Select::make('title')->label('Platform')->options(['github'=>'GitHub','linkedin'=>'LinkedIn','instagram'=>'Instagram'])
                ->required()->unique(ignoreRecord: true),
            TextInput::make('url')->url()->rules(['url:http,https'])->required()->maxLength(2048),
        ];
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageSocialLinks::route('/')];
    }
}
