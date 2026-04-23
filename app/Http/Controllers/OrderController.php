<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'menu']);

        if ($request->filled('search')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            })->orWhereHas('menu', function ($q) use ($request) {
                $q->where('rice_name', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status') && $request->status !== 'All') {
            $query->where('status', $request->status);
        }

        $orders = $query->get();
        $users  = User::all();
        $menus  = Menu::all();

        return view('order', compact('orders', 'users', 'menus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'  => 'required|exists:users,id',
            'menu_id'  => 'required|exists:menus,id',
            'quantity' => 'required|integer|min:1',
            'status'   => 'required|string',
        ]);

        $menu = Menu::findOrFail($request->menu_id);
        $total_cost = $menu->price * $request->quantity;

        Order::create([
            'user_id'    => $request->user_id,
            'menu_id'    => $request->menu_id,
            'quantity'   => $request->quantity,
            'total_cost' => $total_cost,
            'status'     => $request->status,
        ]);

        return redirect()->route('order.index')->with('success', 'Order created successfully.');
    }

    public function edit(Order $order)
    {
        $users = User::all();
        $menus = Menu::all();
        return view('order-edit', compact('order', 'users', 'menus'));
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'user_id'  => 'required|exists:users,id',
            'menu_id'  => 'required|exists:menus,id',
            'quantity' => 'required|integer|min:1',
            'status'   => 'required|string',
        ]);

        $menu = Menu::findOrFail($request->menu_id);
        $total_cost = $menu->price * $request->quantity;

        $order->update([
            'user_id'    => $request->user_id,
            'menu_id'    => $request->menu_id,
            'quantity'   => $request->quantity,
            'total_cost' => $total_cost,
            'status'     => $request->status,
        ]);

        return redirect()->route('order.index')->with('success', 'Order updated successfully.');
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->route('order.index')->with('success', 'Order deleted successfully.');
    }
}