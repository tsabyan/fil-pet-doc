<?php

namespace App\Filament\Widgets;

use App\Models\Patient;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class PatientTableWidget extends BaseWidget
{
    protected static ?string $heading = 'Patients';

    protected static ?int $sort = 3;

    public function table(Table $table): Table
    {

        return $table
            ->query(
                Patient::query()
            )
            ->columns([
                TextColumn::make('name'),
                TextColumn::make('type')
            ]);
    }
}
