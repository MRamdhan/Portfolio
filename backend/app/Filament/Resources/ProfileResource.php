<?php

namespace App\Filament\Resources;

use App\Models\Profile;
use Filament\Actions\EditAction;
use Filament\Forms\Components\{FileUpload, TextInput};
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProfileResource extends Resource
{
    protected static ?string $model = Profile::class;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('first_name')->required()->maxLength(80),
            TextInput::make('last_name')->required()->maxLength(80),
            TextInput::make('role')->required()->maxLength(100),
            TextInput::make('country')->required()->maxLength(100),
            TextInput::make('phone')->tel()->required()->maxLength(30),
            TextInput::make('email')->email()->required()->maxLength(255),
            FileUpload::make('cv')->label('CV (PDF)')->disk('public')->visibility('public')->directory('cv')
                ->preventFilePathTampering()->acceptedFileTypes(['application/pdf'])->maxSize(2048)->required()->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([TextColumn::make('first_name'), TextColumn::make('last_name'), TextColumn::make('role')])
            ->recordActions([EditAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageProfiles::route('/')];
    }
}
