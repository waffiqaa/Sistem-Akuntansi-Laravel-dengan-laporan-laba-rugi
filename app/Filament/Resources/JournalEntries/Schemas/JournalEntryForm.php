<?php

namespace App\Filament\Resources\JournalEntries\Schemas;

use App\Models\Account;
use App\Models\Transaction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class JournalEntryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('transaction_id')
                    ->label('Transaksi')
                    ->options(Transaction::pluck('description', 'id'))
                    ->searchable()
                    ->required(),

                Select::make('account_id')
                    ->label('Akun')
                    ->options(Account::pluck('name', 'id'))
                    ->searchable()
                    ->required(),

                TextInput::make('debit')
                    ->numeric()
                    ->default(0)
                    ->required(),

                TextInput::make('credit')
                    ->numeric()
                    ->default(0)
                    ->required(),
            ]);
    }
}