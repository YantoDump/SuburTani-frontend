<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TransactionController extends Controller
{
    public function create($id)
    {
        $response = Http::withToken(session('api_token'))->get(env('BACKEND_URL') . '/products/' . $id);
        
        if ($response->successful()) {
            $product = json_decode(json_encode($response->json()));
            return view('transaction.create', compact('product'));
        }
        return redirect()->back()->with('error', 'Produk tidak ditemukan');
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'jumlah' => 'required|integer|min:1',
        ]);

        $response = Http::withToken(session('api_token'))->post(env('BACKEND_URL') . '/transactions', [
            'product_id' => $request->product_id,
            'jumlah' => $request->jumlah,
        ]);

        if ($response->successful()) {
            return redirect('/dashboard')->with('success', 'Pembelian berhasil dilakukan!');
        }

        return back()->with('error', $response->json('message') ?? 'Transaksi gagal!');
    }

    public function index()
    {
        $response = Http::withToken(session('api_token'))->get(env('BACKEND_URL') . '/transactions');
        
        $transaction = [];
        if ($response->successful()) {
             $all = json_decode(json_encode($response->json()));
             if (!is_array($all)) $all = [];

             if (session('user.id')) {
                  $transaction = array_filter($all, function($t) {
                      return isset($t->user_id) && $t->user_id == session('user.id');
                  });
             } else {
                  $transaction = $all;
             }
        }

        return view('transaction.index', compact('transaction'));
    }
}
