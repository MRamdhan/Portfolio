<?php

namespace App\Filament;

use Filament\Actions\{DeleteAction, EditAction};
use Filament\Forms\Components\{FileUpload, TextInput, Toggle};
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\{TextColumn, ToggleColumn};
use Filament\Tables\Table;

abstract class ContentResource extends Resource
{
    protected static ?string $recordTitleAttribute = 'title';

    protected static function fields(): array
    {
        return [
            TextInput::make('title')->required()->maxLength(150)->unique(ignoreRecord: true),
            FileUpload::make('image')->disk('public')->visibility('public')->directory(static::getSlug())
                ->preventFilePathTampering()->image()->acceptedFileTypes(['image/png','image/jpeg','image/webp'])->maxSize(2048)->required(),
        ];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            ...static::fields(),
            TextInput::make('position')->integer()->minValue(0)->maxValue(999999)->default(0)->required(),
            Toggle::make('published')->default(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('position')->sortable(),
            TextColumn::make('title')->searchable()->sortable(),
            ToggleColumn::make('published'),
            TextColumn::make('updated_at')->since(),
        ])->defaultSort('position')->reorderable('position')
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }
}
