<?php

namespace App\Filament\Widgets;

use App\Models\NewsletterSubscription;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestNewsletterSubscribers extends BaseWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Latest newsletter subscribers';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                NewsletterSubscription::query()->latest()->limit(5)
            )
            ->columns([
                Tables\Columns\TextColumn::make('email')->copyable(),
                Tables\Columns\TextColumn::make('source')->badge()->placeholder('—'),
                Tables\Columns\TextColumn::make('created_at')->dateTime()->label('Subscribed'),
            ])
            ->paginated(false);
    }
}
