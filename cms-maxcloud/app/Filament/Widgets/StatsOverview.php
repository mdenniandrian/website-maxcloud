<?php

namespace App\Filament\Widgets;

use App\Models\Faq;
use App\Models\Feature;
use App\Models\HostingPackage;
use App\Models\Post;
use App\Models\Testimonial;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Artikel Blog', Post::count())
                ->description('Jumlah semua artikel yang dipublikasikan')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('success'),

            Stat::make('Total Paket Hosting', HostingPackage::count())
                ->description('Jumlah variasi paket yang ditawarkan')
                ->descriptionIcon('heroicon-m-server-stack')
                ->color('info'),

            Stat::make('Total Fitur Unggulan', Feature::count())
                ->description('Jumlah fitur yang ditampilkan di homepage')
                ->descriptionIcon('heroicon-m-sparkles')
                ->color('primary'),
            
            Stat::make('Total Testimoni', Testimonial::count())
                ->description('Jumlah testimoni dari pelanggan')
                ->descriptionIcon('heroicon-m-chat-bubble-left-right')
                ->color('warning'),

            Stat::make('Total FAQ', Faq::count())
                ->description('Jumlah pertanyaan yang sering diajukan')
                ->descriptionIcon('heroicon-m-question-mark-circle')
                ->color('danger'),
        ];
    }
}

