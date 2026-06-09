<?php

namespace App\Filament\Widgets;

use App\Models\Lead;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class LeadsChartWidget extends ChartWidget
{
    protected ?string $heading = 'Leads Kalkulator (30 Hari Terakhir)';
    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $leads = Lead::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $labels = [];
        $data   = [];

        for ($i = 29; $i >= 0; $i--) {
            $date     = Carbon::now()->subDays($i)->format('Y-m-d');
            $labels[] = Carbon::now()->subDays($i)->format('d M');
            $found    = $leads->firstWhere('date', $date);
            $data[]   = $found ? $found->count : 0;
        }

        return [
            'datasets' => [
                [
                    'label'           => 'Leads',
                    'data'            => $data,
                    'borderColor'     => '#800020',
                    'backgroundColor' => 'rgba(128,0,32,0.15)',
                    'fill'            => true,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
