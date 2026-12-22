<?php

namespace App\Filament\Resources\OrderResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class ItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    protected static ?string $title = 'منتجات الطلب';
    protected static ?string $modelLabel = 'عنصر';
    protected static ?string $pluralModelLabel = 'منتجات الطلب';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('product_id')
                    ->label('المنتج')
                    ->relationship('product', 'name')
                    ->disabled(),
                Forms\Components\TextInput::make('qty')
                    ->label('الكمية')
                    ->numeric()
                    ->disabled(),
                Forms\Components\TextInput::make('price')
                    ->label('سعر الوحدة')
                    ->prefix('$')
                    ->numeric()
                    ->disabled(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                Tables\Columns\TextColumn::make('product.name')
                    ->label('المنتج')
                    ->placeholder('منتج محذوف'),
                Tables\Columns\TextColumn::make('qty')
                    ->label('الكمية')
                    ->numeric(),
                Tables\Columns\TextColumn::make('price')
                    ->label('سعر الوحدة')
                    ->money('USD'),
                Tables\Columns\TextColumn::make('subtotal')
                    ->label('المجموع الفرعي')
                    ->state(fn ($record): float => (float) $record->qty * (float) $record->price)
                    ->money('USD'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->actions([
                //
            ])
            ->bulkActions([
                //
            ]);
    }
}