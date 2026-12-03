<?php

namespace App\Filament\Books;

use App\Filament\Books\ConstructionSchedulerRecordResource\Pages;
use App\Models\ConstructionSchedulerRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ConstructionSchedulerRecordResource extends Resource
{
    protected static ?string $model = ConstructionSchedulerRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Construction Scheduler';

    protected static ?string $modelLabel = 'Construction Scheduler';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('job_code')->label('Job code')->required()->maxLength(180),
                Forms\Components\TextInput::make('site_name')->label('Site')->required()->maxLength(180),
                Forms\Components\TextInput::make('percent_done')->label('Percent done')->numeric(),
                Forms\Components\Select::make('priority_band')->label('Priority')->options(['low' => 'Low', 'normal' => 'Normal', 'high' => 'High', 'urgent' => 'Urgent'])->required(),
                Forms\Components\DateTimePicker::make('window_start')->label('Window start'),
                Forms\Components\TextInput::make('tax_amount')->label('Tax')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('job_code')->label('Job code')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('site_name')->label('Site')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('percent_done')->label('Percent done')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('priority_band')->label('Priority')->badge()->searchable(),
                Tables\Columns\TextColumn::make('window_start')->label('Window start')->date()->sortable(),
                Tables\Columns\TextColumn::make('tax_amount')->label('Tax')->searchable()->sortable(),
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
