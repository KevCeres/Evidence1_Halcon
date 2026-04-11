<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Client;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('is_deleted', false)
                       ->with('client') 
                       ->orderBy('created_at', 'desc')
                       ->get();

        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $clients = Client::all();
        return view('orders.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'invoice_number' => 'required',
            'id_client' => 'required',
            'order_date' => 'required|date',
            'delivery_address' => 'required',
        ]);

        Order::create($request->all());

        return redirect()->route('orders.index')->with('success', 'Orden creada correctamente.');
    }

    public function show($id)
{
    // Cargamos la orden con su cliente y sus evidencias para que aparezcan en la galería
    $order = Order::with(['client', 'evidences'])->findOrFail($id);
    return view('orders.show', compact('order'));
}

public function destroy($id)
{
    $order = Order::findOrFail($id);
    $order->update(['is_deleted' => true]);

    return redirect()->route('orders.index')->with('success', 'Orden eliminada (Borrado lógico aplicado).');
}

public function edit($id)
{
    $order = Order::findOrFail($id);
    return view('orders.edit', compact('order'));
}

public function update(Request $request, $id)
{
    $order = Order::findOrFail($id);
    $order->update($request->only('status'));

    return redirect()->route('orders.index')->with('success', 'Estatus actualizado correctamente.');
}
}