<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Client;
use DB;

class ReportController extends Controller {
    public function index(Request $r){
        $totalSales = Sale::sum('total');
        $countSales = Sale::count();

        // ventas por tipo de producto (cantidad vendida)
        $salesByType = SaleItem::join('products','sale_items.product_id','products.id')
            ->select('products.type', DB::raw('SUM(sale_items.quantity) as total_qty'))
            ->groupBy('products.type')
            ->get();

        // % clientes mostrador vs clientes creados
        $mostrador = Sale::whereNull('client_id')->count();
        $conCliente = Sale::whereNotNull('client_id')->count();

        // ventas por ciudad (sum total)
        $salesByCity = Sale::join('clients','sales.client_id','clients.id')
            ->select('clients.city', DB::raw('SUM(sales.total) as total_sales'))
            ->groupBy('clients.city')
            ->get();

        return view('admin.reports.index', compact('totalSales','countSales','salesByType','mostrador','conCliente','salesByCity'));
    }
}
