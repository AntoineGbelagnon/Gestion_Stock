<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    // Liste des ventes
    public function index(Request $request)
    {
        $query = Sale::with(['user', 'customer', 'items']);

        if ($request->filled('search')) {
            $query->where('reference', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $sales = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'today_total'   => Sale::whereDate('created_at', today())->where('status', 'completed')->sum('total'),
            'today_count'   => Sale::whereDate('created_at', today())->where('status', 'completed')->count(),
            'month_total'   => Sale::whereMonth('created_at', now()->month)->where('status', 'completed')->sum('total'),
        ];

        return view('sales.index', compact('sales', 'stats'));
    }

    // Interface caisse (point de vente)
    public function create()
    {
        $products  = Product::active()->where('stock_quantity', '>', 0)->with('category')->orderBy('name')->get();
        $customers = Customer::orderBy('name')->get();
        return view('sales.create', compact('products', 'customers'));
    }

    // Enregistrer une vente
    public function store(Request $request)
    {
        $request->validate([
            'items'                => 'required|array|min:1',
            'items.*.product_id'   => 'required|exists:products,id',
            'items.*.quantity'     => 'required|integer|min:1',
            'items.*.unit_price'   => 'required|numeric|min:0',
            'items.*.discount'     => 'nullable|numeric|min:0',
            'payment_method'       => 'required|in:cash,card,transfer,mobile',
            'amount_paid'          => 'required|numeric|min:0',
            'customer_id'          => 'nullable|exists:customers,id',
            'discount'             => 'nullable|numeric|min:0',
            'tax'                  => 'nullable|numeric|min:0',
            'notes'                => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $subtotal = 0;
            $itemsData = [];

            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);

                if ($product->stock_quantity < $item['quantity']) {
                    return back()->withErrors([
                        'items' => "Stock insuffisant pour le produit : {$product->name}"
                    ])->withInput();
                }

                $itemDiscount = $item['discount'] ?? 0;
                $lineTotal    = ($item['unit_price'] * $item['quantity']) - $itemDiscount;
                $subtotal    += $lineTotal;

                $itemsData[] = [
                    'product_id'   => $product->id,
                    'product_name' => $product->name,
                    'unit_price'   => $item['unit_price'],
                    'quantity'     => $item['quantity'],
                    'discount'     => $itemDiscount,
                    'total'        => $lineTotal,
                ];
            }

            $discount   = $request->discount ?? 0;
            $tax        = $request->tax ?? 0;
            $total      = $subtotal - $discount + $tax;
            $amountPaid = $request->amount_paid;
            $changeDue  = max(0, $amountPaid - $total);

            // Créer la vente
            $sale = Sale::create([
                'reference'      => Sale::generateReference(),
                'user_id'        => Auth::id(),
                'customer_id'    => $request->customer_id,
                'subtotal'       => $subtotal,
                'discount'       => $discount,
                'tax'            => $tax,
                'total'          => $total,
                'amount_paid'    => $amountPaid,
                'change_due'     => $changeDue,
                'payment_method' => $request->payment_method,
                'status'         => 'completed',
                'notes'          => $request->notes,
            ]);

            // Créer les lignes de vente + déduire le stock
            foreach ($itemsData as $itemData) {
                $sale->items()->create($itemData);

                $product = Product::find($itemData['product_id']);
                $stockBefore = $product->stock_quantity;
                $stockAfter  = $stockBefore - $itemData['quantity'];

                $product->decrement('stock_quantity', $itemData['quantity']);

                StockMovement::create([
                    'product_id'   => $product->id,
                    'user_id'      => Auth::id(),
                    'type'         => 'out',
                    'quantity'     => $itemData['quantity'],
                    'stock_before' => $stockBefore,
                    'stock_after'  => $stockAfter,
                    'reason'       => "Vente #{$sale->reference}",
                    'unit_price'   => $itemData['unit_price'],
                ]);
            }

            // Créer la facture automatiquement
            $invoice = Invoice::create([
                'number'      => Invoice::generateNumber(),
                'sale_id'     => $sale->id,
                'customer_id' => $sale->customer_id,
                'issue_date'  => today(),
                'total'       => $total,
                'status'      => 'paid',
            ]);

            DB::commit();

            return redirect()->route('invoices.show', $invoice->id)
                ->with('success', "Vente {$sale->reference} enregistrée avec succès !");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Erreur : ' . $e->getMessage()])->withInput();
        }
    }

    public function show(Sale $sale)
    {
        $sale->load(['items.product', 'customer', 'user', 'invoice']);
        return view('sales.show', compact('sale'));
    }

    public function cancel(Sale $sale)
    {
        if ($sale->status !== 'completed') {
            return back()->with('error', 'Cette vente ne peut pas être annulée.');
        }

        DB::transaction(function () use ($sale) {
            // Remettre le stock
            foreach ($sale->items as $item) {
                $product = $item->product;
                $stockBefore = $product->stock_quantity;
                $product->increment('stock_quantity', $item->quantity);

                StockMovement::create([
                    'product_id'   => $product->id,
                    'user_id'      => Auth::id(),
                    'type'         => 'in',
                    'quantity'     => $item->quantity,
                    'stock_before' => $stockBefore,
                    'stock_after'  => $stockBefore + $item->quantity,
                    'reason'       => "Annulation vente #{$sale->reference}",
                    'unit_price'   => $item->unit_price,
                ]);
            }

            $sale->update(['status' => 'cancelled']);
            if ($sale->invoice) {
                $sale->invoice->update(['status' => 'cancelled']);
            }
        });

        return redirect()->route('sales.index')->with('success', 'Vente annulée.');
    }
}