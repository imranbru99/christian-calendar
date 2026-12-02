<?php

namespace App\Filament\Desk;

use App\Filament\Desk\FeastDayResource\Pages;
use App\Models\FeastDay;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FeastDayResource extends Resource
{
    protected static ?string $model = FeastDay::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'Feasts';

    protected static ?string $modelLabel = 'Christian Calendar';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('feast_name')->label('Feast')->required()->maxLength(180),
                Forms\Components\DatePicker::make('falls_on')->label('Falls on'),
                Forms\Components\Select::make('rank_name')->label('Rank')->options(['solemnity' => 'Solemnity', 'feast' => 'Feast', 'memorial' => 'Memorial', 'feria' => 'Feria'])->required(),
                Forms\Components\Select::make('color_name')->label('Color')->options(['violet' => 'Violet', 'white' => 'White', 'red' => 'Red', 'green' => 'Green'])->required(),
                Forms\Components\TextInput::make('reading_ref')->label('Reading')->required()->maxLength(180),
                Forms\Components\Toggle::make('observed')->label('Observed here'),
                Forms\Components\Textarea::make('notice')->label('Parish notice')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('feast_name')->label('Feast')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('falls_on')->label('Falls on')->date()->sortable(),
                Tables\Columns\TextColumn::make('rank_name')->label('Rank')->badge()->searchable(),
                Tables\Columns\TextColumn::make('color_name')->label('Color')->badge()->searchable(),
                Tables\Columns\TextColumn::make('reading_ref')->label('Reading')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('observed')->label('Observed here')->boolean(),
                Tables\Columns\TextColumn::make('notice')->label('Parish notice')->limit(40)->toggleable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
