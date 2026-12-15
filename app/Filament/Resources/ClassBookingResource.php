<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ClassBookingResource\Pages;
use App\Models\ClassBatch;
use App\Models\ClassBooking;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

/**
 * Seat bookings and call-back requests from the Class page and the header
 * popup. Confirming a booking does not change the batch's seat count — update
 * "Seats booked" on the batch (Website Pages → Masterclass) as well.
 */
class ClassBookingResource extends Resource
{
    protected static ?string $model = ClassBooking::class;

    protected static ?string $navigationGroup = 'Inquiries';

    protected static ?string $navigationIcon = 'heroicon-o-ticket';

    protected static ?int $navigationSort = 5;

    protected static ?string $navigationLabel = 'Training Bookings';

    protected static ?string $modelLabel = 'training booking';

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::where('status', 'new')->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Request')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('type')->options(ClassBooking::TYPES)->disabled(),
                    Forms\Components\Select::make('status')->options(ClassBooking::STATUSES)->required()->native(false)
                        ->helperText('Confirming here does not change seat counts — update the batch as well.'),
                    Forms\Components\TextInput::make('name')->disabled(),
                    Forms\Components\TextInput::make('phone')->disabled(),
                    Forms\Components\TextInput::make('email')->disabled(),
                    Forms\Components\TextInput::make('city')->label('City / location')->disabled(),
                    Forms\Components\TextInput::make('format')->disabled(),
                    Forms\Components\Select::make('class_batch_id')->label('Batch')
                        ->options(fn () => ClassBatch::orderByDesc('starts_on')->get()->mapWithKeys(fn ($b) => [$b->id => $b->name.' · '.$b->format_label.' · '.$b->date_label]))
                        ->placeholder('Any upcoming batch')
                        ->disabled(),
                    Forms\Components\TextInput::make('seats')->disabled(),
                    Forms\Components\TextInput::make('preferred_time')->label('Best time to call / slot')->disabled(),
                    Forms\Components\DatePicker::make('preferred_date')->label('Requested date')->disabled(),
                    Forms\Components\Textarea::make('message')->disabled()->rows(4)->columnSpanFull(),
                    Forms\Components\TextInput::make('ip_address')->label('IP address')->disabled(),
                    Forms\Components\DateTimePicker::make('created_at')->label('Received')->disabled(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('type')->badge()
                    ->formatStateUsing(fn (string $state) => ClassBooking::TYPES[$state] ?? $state)
                    ->color(fn (string $state) => match ($state) {
                        'callback' => 'warning',
                        'ceo_call' => 'info',
                        default => 'primary',
                    }),
                Tables\Columns\TextColumn::make('name')->searchable(),
                Tables\Columns\TextColumn::make('phone')->searchable()->copyable(),
                Tables\Columns\TextColumn::make('email')->searchable()->copyable()->toggleable(),
                Tables\Columns\TextColumn::make('batch.batch_number')->label('Batch')
                    ->formatStateUsing(fn ($state) => '#'.$state)->placeholder('Any'),
                Tables\Columns\TextColumn::make('format')->formatStateUsing(fn (?string $state) => ClassBatch::FORMATS[$state] ?? $state)->placeholder('—'),
                Tables\Columns\TextColumn::make('seats')->placeholder('—'),
                Tables\Columns\TextColumn::make('city')->toggleable()->placeholder('—'),
                Tables\Columns\TextColumn::make('preferred_time')->label('Call time / slot')->toggleable()->placeholder('—'),
                Tables\Columns\TextColumn::make('preferred_date')->label('Slot date')->date('j M Y')->sortable()->toggleable()->placeholder('—'),
                Tables\Columns\TextColumn::make('status')->badge()
                    ->formatStateUsing(fn (string $state) => ClassBooking::STATUSES[$state] ?? $state)
                    ->color(fn (string $state) => match ($state) {
                        'new' => 'danger',
                        'contacted' => 'warning',
                        'confirmed' => 'success',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('created_at')->dateTime('j M Y, g:i A')->sortable()->label('Received'),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('type')->options(ClassBooking::TYPES),
                Tables\Filters\SelectFilter::make('status')->options(ClassBooking::STATUSES),
                Tables\Filters\SelectFilter::make('class_batch_id')->label('Batch')
                    ->options(fn () => ClassBatch::orderByDesc('starts_on')->get()->mapWithKeys(fn ($b) => [$b->id => $b->name.' · '.$b->format_label])),
            ])
            ->actions([
                Tables\Actions\Action::make('contacted')
                    ->label('Mark contacted')
                    ->icon('heroicon-o-phone')
                    ->visible(fn (ClassBooking $r) => $r->status === 'new')
                    ->action(fn (ClassBooking $r) => $r->update(['status' => 'contacted'])),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListClassBookings::route('/'),
            'edit' => Pages\EditClassBooking::route('/{record}/edit'),
        ];
    }
}
