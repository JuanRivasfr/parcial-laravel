<?php

namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller {
    public function index(){
        $products = Product::orderBy('name')->get();
        return view('admin.products.index', compact('products'));
    }
    public function create(){ return view('admin.products.create'); }
    public function store(Request $r){
        $r->validate(['name'=>'required','price'=>'required|numeric','type'=>'required|in:empanada,papa']);
        Product::create($r->only('name','description','price','type'));
        return redirect()->route('products.index')->with('success','Producto creado');
    }
    public function edit(Product $product){ return view('admin.products.edit', compact('product')); }
    public function update(Request $r, Product $product){
        $r->validate(['name'=>'required','price'=>'required|numeric','type'=>'required|in:empanada,papa']);
        $product->update($r->only('name','description','price','type'));
        return redirect()->route('products.index')->with('success','Producto actualizado');
    }
    public function destroy(Product $product){
        if($product->saleItems()->exists()){
            return redirect()->back()->with('error','No se puede borrar un producto con ventas registradas.');
        }
        $product->delete();
        return redirect()->route('products.index')->with('success','Producto borrado');
    }
}
