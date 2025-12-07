<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ProductController extends Controller
{
    public function index()
    {
        $response = Http::withToken(session('api_token'))->get(env('BACKEND_URL') . '/products');
        $products = $response->successful() ? json_decode(json_encode($response->json())) : [];
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $response = Http::withToken(session('api_token'));
        
        if ($request->hasFile('gambar')) {
             $file = $request->file('gambar');
             $response->attach(
                 'gambar', file_get_contents($file->getRealPath()), $file->getClientOriginalName()
             );
        }
        
        $response = $response->post(env('BACKEND_URL') . '/products', [
             'nama' => $request->nama,
             'deskripsi' => $request->deskripsi,
             'harga' => (int) $request->harga,
             'stok' => (int) $request->stok, 
        ]);

        if ($response->successful()) {
            return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan!');
        }
        
        return back()->withErrors($response->json() ?? ['error' => 'Gagal menambahkan produk']);
    }

    public function edit($id)
    {
        $response = Http::withToken(session('api_token'))->get(env('BACKEND_URL') . '/products/' . $id);
        
        if ($response->successful()) {
             $product = json_decode(json_encode($response->json()));
             return view('products.edit', compact('product'));
        }
        
        return redirect()->route('products.index')->with('error', 'Produk tidak ditemukan');
    }

    public function update(Request $request, $id)
    {
        $response = Http::withToken(session('api_token'));
        
        if ($request->hasFile('gambar')) {
             $file = $request->file('gambar');
             $response->attach(
                 'gambar', file_get_contents($file->getRealPath()), $file->getClientOriginalName()
             );
        }
        
        // Spoofing PUT method for multipart support
        $response = $response->post(env('BACKEND_URL') . '/products/' . $id, [
             '_method' => 'PUT',
             'nama' => $request->nama,
             'deskripsi' => $request->deskripsi,
             'harga' => (int) $request->harga,
             'stok' => (int) $request->stok, 
        ]);

        if ($response->successful()) {
            return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui!');
        }

        return back()->withErrors($response->json() ?? ['error' => 'Gagal memperbarui produk']);
    }

    public function destroy($id)
    {
        $response = Http::withToken(session('api_token'))->delete(env('BACKEND_URL') . '/products/' . $id);
        
        if ($response->successful()) {
            return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus!');
        }
        
        return back()->with('error', 'Gagal menghapus produk');
    }
}
