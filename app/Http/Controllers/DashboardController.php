<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $name = Auth::user()->name;

        return view('dashboard.index', [
            'title' => 'Dashboard',
            'name' => Auth::user()->name,
            'totalProducts' => Product::count(),
            'totalTransactions' => Transaction::count(),
            'latestProducts' => Product::latest()->take(5)->get(),
        ]);
    }
}
