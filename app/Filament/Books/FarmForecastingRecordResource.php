<?php

namespace App\Filament\Books;

use App\Filament\Books\FarmForecastingRecordResource\Pages;
use App\Models\FarmForecastingRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FarmForecastingRecordResource extends Resource
{
    protected static ?string $model = FarmForecastingRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Farm Forecasting';

    protected static ?string $modelLabel = 'Farm Forecasting';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('field_code')->label('Field')->required()->maxLength(180),
                Forms\Components\TextInput::make('crop_name')->label('Crop or herd')->required()->maxLength(180),
                Forms\Components\Textarea::make('field_note')->label('Field note')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('owner_name')->label('Owner')->required()->maxLength(180),
                Forms\Components\Select::make('priority_band')->label('Priority')->options(['low' => 'Low', 'normal' => 'Normal', 'high' => 'High', 'urgent' => 'Urgent'])->required(),
                Forms\Components\Textarea::make('condition_note')->label('Condition')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('field_code')->label('Field')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('crop_name')->label('Crop or herd')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('field_note')->label('Field note')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('owner_name')->label('Owner')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('priority_band')->label('Priority')->badge()->searchable(),
                Tables\Columns\TextColumn::make('condition_note')->label('Condition')->limit(40)->toggleable(),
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
