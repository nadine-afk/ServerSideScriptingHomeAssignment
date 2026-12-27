<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Motorcycle;

class OrderController extends Controller
{
    //shows all the orders
    public function index()
    {
        $orders = Order::with('motorcycle')->latest()->get();

        return view('orders.index', compact('orders'));
    }

    //saves the order request from thr home page
    public function store(Request $request)
    {
        $data = $this->validateOrder($request);
        $data['total_price'] = $this->totalPrice($data);

        Order::create($data);

        return redirect()->route('home')->with('success', 'Order placed successfully.');
    }

    //shows the form to edit an order
    public function edit(Order $order)
    {
        $motorcycles = Motorcycle::with('category')->orderBy('name')->get();

        return view('orders.edit', compact('order', 'motorcycles'));
    }

    //checks the changes 
    public function update(Request $request, Order $order)
    {
        $data = $this->validateOrder($request);
        $data['total_price'] = $this->totalPrice($data);

        $order->update($data);

        return redirect()->route('orders.index')->with('success', 'Order updated.');
    }

    //pdf invoice for one order and downloads it
    public function invoice(Order $order){
        $order->load('motorcycle.category');

        $pdf = Pdf::loadView('orders.invoice', compact('order'));

        return $pdf->download('invoice-' . $order->id . '.pdf');
    }

    //deletes an order
    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Order deleted');
    }


    //checks for the home page and edit form
    private function validateOrder(Request $request){
        return $request->validate([
            'motorcycle_id' => 'required|exists:motorcycles,id',
            'quantity' => 'required|integer|min:1|max:10',
            'customer_name' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'age' => 'required|integer|min:18|max:100',
        ]);
    }

    
    private function totalPrice($data)
    {
        $motorcycle = Motorcycle::findOrFail($data['motorcycle_id']);

        return $motorcycle->price * $data['quantity'];
    }
}
