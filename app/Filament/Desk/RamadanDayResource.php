<?php

namespace App\Filament\Desk;

use App\Filament\Desk\RamadanDayResource\Pages;
use App\Models\RamadanDay;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RamadanDayResource extends Resource
{
    protected static ?string $model = RamadanDay::class;

    protected static ?string $navigationIcon = 'heroicon-o-moon';

    protected static ?string $navigationLabel = 'Ramadan';

    protected static ?string $modelLabel = 'Ramadan Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('day_label')->label('Day')->required()->maxLength(180),
                Forms\Components\DatePicker::make('fast_on')->label('Date'),
                Forms\Components\TextInput::make('suhur_time')->label('Suhur')->required()->maxLength(180),
                Forms\Components\TextInput::make('iftar_time')->label('Iftar')->required()->maxLength(180),
                Forms\Components\Toggle::make('kept')->label('Fast kept'),
                Forms\Components\Toggle::make('qada')->label('Owed as qada'),
                Forms\Components\Textarea::make('family_note')->label('Household note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('day_label')->label('Day')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('fast_on')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('suhur_time')->label('Suhur')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('iftar_time')->label('Iftar')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('kept')->label('Fast kept')->boolean(),
                Tables\Columns\IconColumn::make('qada')->label('Owed as qada')->boolean(),
                Tables\Columns\TextColumn::make('family_note')->label('Household note')->limit(40)->toggleable(),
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
