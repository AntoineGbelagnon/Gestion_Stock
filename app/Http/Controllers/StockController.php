<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $query = StockMovement::with(['product', 'user']);

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $movements = $query->latest()->paginate(20)->withQueryString();
        $products  = Product::active()->orderBy('name')->get();

        $stats = [
            'total_in'        => StockMovement::where('type', 'in')->sum('quantity'),
            'total_out'       => StockMovement::where('type', 'out')->sum('quantity'),
            'low_stock_count' => Product::lowStock()->count(),
            'out_of_stock'    => Product::where('stock_quantity', 0)->count(),
        ];

        return view('stock.index', compact('movements', 'products', 'stats'));
    }

    public function lowStock()
    {
        $products = Product::with('category')
            ->lowStock()
            ->active()
            ->orderBy('stock_quantity')
            ->get();

        return view('stock.low-stock', compact('products'));
    }
}