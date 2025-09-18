<?php

namespace App\Http\Controllers;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller {
    public function index(){ $clients = Client::orderBy('name')->get(); return view('admin.clients.index', compact('clients')); }
    public function create(){ return view('admin.clients.create'); }
    public function store(Request $r){
        $r->validate(['name'=>'required']);
        Client::create($r->only('document_type','document_number','name','address','city','phone'));
        return redirect()->route('clients.index')->with('success','Cliente creado');
    }
    public function edit(Client $client){ return view('admin.clients.edit', compact('client')); }
    public function update(Request $r, Client $client){
        $r->validate(['name'=>'required']);
        $client->update($r->only('document_type','document_number','name','address','city','phone'));
        return redirect()->route('clients.index')->with('success','Cliente actualizado');
    }
    public function destroy(Client $client){
        $client->delete();
        return redirect()->route('clients.index')->with('success','Cliente borrado');
    }
}
