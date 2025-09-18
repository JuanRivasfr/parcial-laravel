<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Client;
use App\Models\Sale;
use App\Models\SaleItem;
use DB;

class PosController extends Controller 
{
    public function index()
    {
        $products = Product::orderBy('name')->get();
        $clients = Client::orderBy('name')->get();
        return view('pos.index', compact('products','clients'));
    }

    public function store(Request $r)
    {
        $r->validate([
            'product_id' => 'required|array',
            'quantity'   => 'required|array',
        ]);

        $productIds = $r->product_id;
        $quantities = $r->quantity;

        // 👇 Manejo de cliente
        $client_id = null;

        if ($r->client_type === 'existing') {
            // Cliente ya registrado
            $client_id = $r->client_id ?: null;

        } elseif ($r->client_type === 'new' && $r->has('new_client')) {
            // Crear nuevo cliente
            $data = $r->input('new_client');
            $client = Client::create([
                'document_type'   => $data['type_doc'] ?? '',
                'document_number' => $data['num_doc'] ?? '',
                'name'     => $data['name'] ?? '',
                'address'  => $data['address'] ?? null,
                'city'     => $data['city'] ?? null,
                'phone'    => $data['phone'] ?? null,
            ]);
            $client_id = $client->id;
        }
        // Si es "mostrador", simplemente queda null

        // 👇 Productos de la venta
        $items = [];
        $total = 0;

        foreach ($productIds as $i => $pid) {
            $qty = intval($quantities[$i] ?? 0);
            if ($qty <= 0) continue;

            $product = Product::find($pid);
            if (!$product) continue;

            $price    = $product->price;
            $subtotal = $price * $qty;

            $items[] = [
                'product_id' => $product->id,
                'quantity'   => $qty,
                'price'      => $price,
                'subtotal'   => $subtotal
            ];

            $total += $subtotal;
        }

        if (count($items) === 0) {
            return redirect()->back()->with('error', 'Selecciona al menos un producto con cantidad mayor a 0.');
        }

        // 👇 Guardar venta y detalles
        DB::transaction(function() use ($items, $client_id, $total) {
            $sale = Sale::create([
                'client_id' => $client_id,
                'user_id'   => auth()->id() ?? null, // opcional: asignar usuario logueado
                'total'     => $total,
                'sold_at'   => now()
            ]);

            foreach ($items as $it) {
                SaleItem::create([
                    'sale_id'   => $sale->id,
                    'product_id'=> $it['product_id'],
                    'quantity'  => $it['quantity'],
                    'price'     => $it['price'],
                    'subtotal'  => $it['subtotal']
                ]);
            }
        });

        return redirect()->route('pos.index')->with('success','Venta registrada correctamente.');
    }
}
