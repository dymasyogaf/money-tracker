<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Transaction;

Route::get('/', function () {
    return view('index');
});

Route::post('/transactions', function (Request $request) {
    Transaction::create([
        'description' => $request->description,
        'amount' => $request->amount,
        'category' => $request->category,
        'type' => $request->add_transaction, // income / expense
    ]);

    return back()->with('success', 'Transaksi berhasil ditambahkan!');
})->name('transactions.store');