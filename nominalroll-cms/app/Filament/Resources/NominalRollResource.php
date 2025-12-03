<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NominalRollResource\Pages;
use App\Models\NominalRoll;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\BulkAction;
use Illuminate\Database\Eloquent\Collection;

class NominalRollResource extends Resource
{
    protected static ?string $model = NominalRoll::class;

    protected static ?string $navigationIcon = 'heroicon-s-document';

    protected static ?string $navigationLabel = 'Nominal Roll';

    protected static ?string $modelLabel = 'Nominal Roll';

    protected static ?string $pluralModelLabel = 'Nominal Rolls';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Basic Information')
                    ->schema([
                        Forms\Components\TextInput::make('name_of_satsang_place')
                            ->label('Name of Satsang Place')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('area')
                            ->label('Area')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('zone')
                            ->label('Zone')
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Leadership Information')
                    ->schema([
                        Forms\Components\TextInput::make('jathedar_name')
                            ->label('Jathedar Name')
                            ->maxLength(255),
                    ]),

                Forms\Components\Section::make('Vehicle Information')
                    ->schema([
                        Forms\Components\TextInput::make('driver_name')
                            ->label('Driver Name')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('type_of_vehicle')
                            ->label('Type of Vehicle')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('vehicle_number')
                            ->label('Vehicle Number')
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Sewa Information')
                    ->schema([
                        Forms\Components\TextInput::make('place_of_sewa')
                            ->label('Place of Sewa')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('sewa_start_date')
                            ->label('Sewa Start Date')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('sewa_end_date')
                            ->label('Sewa End Date')
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Additional Information')
                    ->schema([
                        Forms\Components\Textarea::make('others')
                            ->label('Lists')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('jathedar_name')
                    ->label('Jathedar')
                    ->searchable()
                    ->sortable(),
                    Tables\Columns\TextColumn::make('place_of_sewa')
                    ->label('Place of Sewa')
                    ->searchable()
                    ->sortable(),
                // Tables\Columns\TextColumn::make('driver_name')
                //     ->label('Driver')
                //     ->searchable()
                //     ->sortable(),
                Tables\Columns\TextColumn::make('type_of_vehicle')
                    ->label('Vehicle Type')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('vehicle_number')
                    ->label('Vehicle Number')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated At')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('zone')
                    ->label('Zone')
                    ->options(function () {
                        return NominalRoll::distinct()
                            ->pluck('zone', 'zone')
                            ->filter()
                            ->toArray();
                    }),
                Tables\Filters\SelectFilter::make('area')
                    ->label('Area')
                    ->options(function () {
                        return NominalRoll::distinct()
                            ->pluck('area', 'area')
                            ->filter()
                            ->toArray();
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Action::make('view')
                    ->label('View PDF')
                    ->icon('heroicon-o-eye')
                    ->url(fn (NominalRoll $record): string => route('nominal-roll.view', $record))
                    ->openUrlInNewTab()
                    ->color('primary'),
                Action::make('print')
                    ->label('Print PDF')
                    ->icon('heroicon-o-printer')
                    ->url(fn (NominalRoll $record): string => route('nominal-roll.print', $record))
                    ->openUrlInNewTab()
                    ->color('info'),
                Action::make('download')
                    ->label('Download PDF')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(fn (NominalRoll $record): string => route('nominal-roll.download', $record))
                    ->color('success'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNominalRolls::route('/'),
            'create' => Pages\CreateNominalRoll::route('/create'),
            'edit' => Pages\EditNominalRoll::route('/{record}/edit'),
        ];
    }
}
