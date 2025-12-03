<?php

namespace App\Filament\Widgets;

use App\Models\NominalRoll;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class NominalRollTableWidget extends BaseWidget
{
    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Recent Nominal Roll Entries';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                NominalRoll::query()->latest()->limit(10)
            )
            ->columns([
                Tables\Columns\TextColumn::make('name_of_satsang_place')
                    ->label('Satsang Place')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('area')
                    ->label('Area')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('jathedar_name')
                    ->label('Jathedar')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('driver_name')
                    ->label('Driver')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime()
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\Action::make('view')
                    ->label('View')
                    ->icon('heroicon-o-eye')
                    ->url(fn (NominalRoll $record): string => route('filament.admin.resources.nominal-rolls.edit', $record))
                    ->openUrlInNewTab(false),
            ]);
    }
}
