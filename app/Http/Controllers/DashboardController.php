<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $response = \Illuminate\Support\Facades\Http::withToken(session('api_token'))
            ->get(env('BACKEND_URL') . '/products');
            
        $products = [];
        if ($response->successful()) {
            $products = json_decode(json_encode($response->json()));
        }

        return view('dashboard', compact('products'));
    }
}
