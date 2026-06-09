<?php

namespace App\Filament\Widgets;

use App\Models\Lead;
use App\Models\Portfolio;
use App\Models\Post;
use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('Total Produk', Product::count())
                ->description('Produk kitchen set')
                ->descriptionIcon('heroicon-o-cube')
                ->color('primary')
                ->url(route('filament.admin.resources.products.index')),

            Stat::make('Total Portfolio', Portfolio::count())
                ->description('Hasil pekerjaan')
                ->descriptionIcon('heroicon-o-squares-2x2')
                ->color('success')
                ->url(route('filament.admin.resources.portfolios.index')),

            Stat::make('Total Artikel', Post::count())
                ->description('Blog / artikel')
                ->descriptionIcon('heroicon-o-document-text')
                ->color('warning')
                ->url(route('filament.admin.resources.posts.index')),

            Stat::make('Total Leads Kalkulator', Lead::count())
                ->description('Dari kalkulator')
                ->descriptionIcon('heroicon-o-calculator')
                ->color('danger')
                ->url(route('filament.admin.resources.leads.index')),
        ];
    }
}
