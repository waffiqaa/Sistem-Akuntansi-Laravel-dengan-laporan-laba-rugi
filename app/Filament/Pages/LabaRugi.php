<?php

namespace App\Filament\Pages;

use App\Models\JournalEntry;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class LabaRugi extends Page
{
    protected string $view = 'filament.pages.laba-rugi';

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedPresentationChartLine;

    protected static ?string $navigationLabel = 'Laba Rugi';

    protected static ?string $title = 'Laporan Laba Rugi';

    public $pendapatan = 0;
    public $beban = 0;
    public $labaBersih = 0;

    public function mount(): void
    {
        $this->pendapatan = JournalEntry::whereHas('account', function ($q) {
            $q->where('type', 'revenue');
        })->sum('credit');

        $this->beban = JournalEntry::whereHas('account', function ($q) {
            $q->where('type', 'expense');
        })->sum('debit');

        $this->labaBersih = $this->pendapatan - $this->beban;
    }
}