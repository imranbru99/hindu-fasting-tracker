<?php

namespace App\Filament\Desk;

use App\Filament\Desk\VratDayResource\Pages;
use App\Models\VratDay;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class VratDayResource extends Resource
{
    protected static ?string $model = VratDay::class;

    protected static ?string $navigationIcon = 'heroicon-o-moon';

    protected static ?string $navigationLabel = 'Vrats';

    protected static ?string $modelLabel = 'Hindu Fasting Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('vrat_name')->label('Vrat')->required()->maxLength(180),
                Forms\Components\DatePicker::make('kept_on')->label('Day'),
                Forms\Components\TextInput::make('allowed_food')->label('Allowed food')->required()->maxLength(180),
                Forms\Components\Toggle::make('kept')->label('Kept'),
                Forms\Components\TextInput::make('until_hour')->label('Until')->required()->maxLength(180),
                Forms\Components\Select::make('vrata_type')->label('Type')->options(['ekadashi' => 'Ekadashi', 'pradosh' => 'Pradosh', 'navratri' => 'Navratri', 'monday' => 'Monday', 'personal' => 'Personal'])->required(),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('vrat_name')->label('Vrat')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('kept_on')->label('Day')->date()->sortable(),
                Tables\Columns\TextColumn::make('allowed_food')->label('Allowed food')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('kept')->label('Kept')->boolean(),
                Tables\Columns\TextColumn::make('until_hour')->label('Until')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('vrata_type')->label('Type')->badge()->searchable(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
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
