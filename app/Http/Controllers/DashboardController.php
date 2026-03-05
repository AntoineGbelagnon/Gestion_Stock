<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use App\Models\Fournisseur;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $dashboardData = [
            'total_products'    => Produit::count(),
            'low_stock_count'   => Produit::whereColumn('quantite_stock', '<=', 'stock_minimum')->count(),
            'total_sales_today' => 0,
            'profit_today'      => 0,
            'recent_sales'      => [],
            'top_products'      => [],
        ];

        return view('dashboard', compact('dashboardData'));
    }
}