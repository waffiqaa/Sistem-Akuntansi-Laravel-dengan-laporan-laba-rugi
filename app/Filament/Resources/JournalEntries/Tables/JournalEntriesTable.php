<?php

namespace App\Filament\Resources\JournalEntries\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class JournalEntriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
    TextColumn::make('transaction.description')
        ->label('Transaksi')
        ->searchable(),

    TextColumn::make('account.name')
        ->label('Akun')
        ->searchable(),

    TextColumn::make('debit')
        ->label('Debit')
        ->numeric()
        ->sortable(),

    TextColumn::make('credit')
        ->label('Credit')
        ->numeric()
        ->sortable(),
])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
