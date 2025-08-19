<?php

namespace App\Filament\Pages;

use App\Filament\Resources\OwnerResource;
use App\Filament\Resources\PatientResource;
use App\Filament\Resources\PatientResource\Widgets\PatientCountByTypeChart;
use App\Filament\Resources\ToolResource;
use App\Filament\Widgets\PatientTypeOverview;
use App\Filament\Widgets\TreatmentsChart;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Filament\Widgets\StatsOverviewWidget;

class Settings extends Page
{
    protected static string $view = 'filament.pages.settings';

    protected ?string $subheading = 'Manage your application settings';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationGroup = 'Customize';

    // public static function canAccess(): bool
    // {
    //     return auth()->user()->id !== 1;
    // }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('tools')
                ->action(fn () => redirect()->to(ToolResource::getUrl('index'))),
            Action::make('patients')
                ->action(fn () => redirect()->to(PatientResource::getUrl('index'))),
            Action::make('owners')
                ->action(fn () => redirect()->to(OwnerResource::getUrl('index'))),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            PatientTypeOverview::class,
            TreatmentsChart::class,
            PatientCountByTypeChart::class,
        ];
    }
}
