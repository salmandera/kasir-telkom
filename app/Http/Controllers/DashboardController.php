<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;

class DashboardController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $totalProducts = Product::count();
        $totalSales = Transaction::sum('total');
        $totalUsers = User::count();
        $recentTransactions = Transaction::with('user')->latest()->take(5)->get();
        $lowStockProducts = Product::where('stock', '<', 10)->take(5)->get();

        return view('dashboard', compact('totalProducts', 'totalSales', 'totalUsers', 'recentTransactions', 'lowStockProducts'));
    }
}