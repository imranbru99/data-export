<?php

namespace App\Filament\Desk;

use App\Filament\Desk\DataExportResource\Pages;
use App\Models\DataExport;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DataExportResource extends Resource
{
    protected static ?string $model = DataExport::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-down-tray';

    protected static ?string $navigationLabel = 'Exports';

    protected static ?string $modelLabel = 'Data Export';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('set_name')->label('Set')->required()->maxLength(180),
                Forms\Components\Select::make('format')->label('Format')->options(['csv' => 'Csv', 'xlsx' => 'Xlsx', 'json' => 'Json'])->required(),
                Forms\Components\DatePicker::make('ran_on')->label('Ran'),
                Forms\Components\TextInput::make('who')->label('Who')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('set_name')->label('Set')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('format')->label('Format')->badge()->searchable(),
                Tables\Columns\TextColumn::make('ran_on')->label('Ran')->date()->sortable(),
                Tables\Columns\TextColumn::make('who')->label('Who')->searchable()->sortable(),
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
