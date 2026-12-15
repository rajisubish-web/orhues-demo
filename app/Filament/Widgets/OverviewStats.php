<?php

namespace App\Filament\Widgets;

use App\Models\BlogPost;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscription;
use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OverviewStats extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $subscribersLast7Days = NewsletterSubscription::query()
            ->where('created_at', '>=', now()->subDays(7))
            ->count();

        return [
            Stat::make('Newsletter subscribers', NewsletterSubscription::count())
                ->description("$subscribersLast7Days in the last 7 days")
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),

            Stat::make('Unread messages', ContactMessage::where('is_read', false)->count())
                ->description('Awaiting reply')
                ->descriptionIcon('heroicon-m-envelope')
                ->color('warning'),

            Stat::make('Active products', Product::where('is_active', true)->count())
                ->description('Live in catalog')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('primary'),

            Stat::make('Published posts', BlogPost::whereNotNull('published_at')->count())
                ->description('On the journal')
                ->descriptionIcon('heroicon-m-pencil-square')
                ->color('info'),
        ];
    }
}
