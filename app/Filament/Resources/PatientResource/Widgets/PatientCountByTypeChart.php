<?php

namespace App\Filament\Resources\PatientResource\Widgets;

use App\Models\Patient;
use Filament\Widgets\ChartWidget;

class PatientCountByTypeChart extends ChartWidget
{
    protected static ?string $heading = 'Patient Count by Type';

    protected function getData(): array
    {
        $data = Patient::query()
            ->selectRaw('type, count(*) as count')
            ->groupBy('type')
            ->get();

        $colors = [
            '#4BC0C0', // Teal
            '#9966FF', // Purple
            '#FF9F40', // Orange
        ];

        $labels = collect($data)->pluck('type')->values();
        $counts = collect($data)->pluck('count')->values();

        return [
            'datasets' => [
                [
                    'label' => 'Total by Type',
                    'data' => $counts,
                    'backgroundColor' => $labels->map(function ($_, $i) use ($colors) {
                        return $colors[$i % count($colors)];
                    }),
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
