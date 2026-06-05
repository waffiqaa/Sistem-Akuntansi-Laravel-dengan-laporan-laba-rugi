<?php

namespace App\Http\Controllers;

use App\Models\JournalEntry;

class LabaRugiController extends Controller
{
    public function index()
    {
        $pendapatan = JournalEntry::whereHas('account', function ($q) {
            $q->where('type', 'revenue');
        })->sum('credit');

        $beban = JournalEntry::whereHas('account', function ($q) {
            $q->where('type', 'expense');
        })->sum('debit');

        $labaBersih = $pendapatan - $beban;

        return view('laba-rugi', compact(
            'pendapatan',
            'beban',
            'labaBersih'
        ));
    }
}