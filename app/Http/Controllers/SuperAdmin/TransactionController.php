<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::where('status', 'success')
                                    ->latest()
                                    ->paginate(10);
        return view('super_admin.transactions.index', compact('transactions'));
    }

    public function show(Transaction $transaction)
    {
        return view('super_admin.transactions.show', compact('transaction'));
    }
}