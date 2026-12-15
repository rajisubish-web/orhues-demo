<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FooterLinkResource\Pages;
use App\Models\FooterLink;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FooterLinkResource extends Resource
{
    protected static ?string $model = FooterLink::class;

    protected static ?string $navigationGroup = 'Global';

    protected static ?string $navigationIcon = 'heroicon-o-link';

    protected static ?int $navigationSort = 30;

    protected static ?string $navigationLabel = 'Navigation Links';

    protected static ?string $modelLabel = 'Navigation link';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('group')
                ->options(FooterLink::GROUPS)
                ->helperText('Where this link appears on the site.')
                ->required(),
            Forms\Components\TextInput::make('label')->required()->maxLength(80),
            Forms\Components\TextInput::make('route_name')
                ->label('Route name (optional)')
                ->helperText('If set, link resolves to this Laravel route (e.g. home, shop, contact) and is highlighted when active.')
                ->maxLength(80),
            Forms\Components\TextInput::make('url')
                ->label('URL (used when no route name is set)')
                ->maxLength(255),
            Forms\Components\TextInput::make('icon')
                ->helperText('Material Symbols name, e.g. local_florist. See fonts.google.com/icons')
                ->maxLength(60),
            Forms\Components\Select::make('parent_id')
                ->label('Sits inside')
                ->placeholder('Nothing — this is a top-level menu item')
                ->helperText('Choose a menu to make this one of its dropdown items. '
                    .'A dropdown item takes its parent’s group automatically.')
                // Top-level rows only, and never the row being edited, which
                // would make a menu its own parent.
                ->options(fn (?FooterLink $record): array => FooterLink::query()
                    ->topLevel()
                    ->when($record, fn ($query) => $query->whereKeyNot($record->getKey()))
                    ->orderBy('group')
                    ->orderBy('sort_order')
                    ->get()
                    ->mapWithKeys(fn (FooterLink $link): array => [
                        $link->id => $link->label.' — '.(FooterLink::GROUPS[$link->group] ?? $link->group),
                    ])
                    ->all())
                ->searchable()
                ->native(false),
            Forms\Components\Toggle::make('is_active')->default(true),
            Forms\Components\TextInput::make('sort_order')->numeric()->default(0),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('group')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => FooterLink::GROUPS[$state] ?? $state)
                    ->sortable(),
                Tables\Columns\TextColumn::make('label')->searchable(),
                Tables\Columns\TextColumn::make('parent.label')
                    ->label('Inside')
                    ->badge()
                    ->color('gray')
                    ->placeholder('—'),
                Tables\Columns\TextColumn::make('route_name')->toggleable(),
                Tables\Columns\TextColumn::make('url')->limit(40),
                Tables\Columns\TextColumn::make('icon'),
                Tables\Columns\IconColumn::make('is_active')->boolean(),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->filters([
                Tables\Filters\SelectFilter::make('group')->options(FooterLink::GROUPS),
                Tables\Filters\TernaryFilter::make('parent_id')
                    ->label('Dropdown items')
                    ->placeholder('All links')
                    ->trueLabel('Dropdown items only')
                    ->falseLabel('Top-level menus only')
                    ->queries(
                        true: fn ($query) => $query->whereNotNull('parent_id'),
                        false: fn ($query) => $query->whereNull('parent_id'),
                        blank: fn ($query) => $query,
                    ),
                Tables\Filters\TernaryFilter::make('is_active'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFooterLinks::route('/'),
            'create' => Pages\CreateFooterLink::route('/create'),
            'edit' => Pages\EditFooterLink::route('/{record}/edit'),
        ];
    }
}
