<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;

class OrderController extends Controller
{
    public function index() {
        $menus = Menu::where('is_active',1)->get();
        return view('menus', compact('menus'));
    }

    public function store(Request $r) {
        $order = Order::create([
            'user_id' => auth()->id(),
            'total' => 0
        ]);

        $total = 0;

        foreach ($r->menus as $id => $qty) {
            if ($qty > 0) {
                $menu = Menu::find($id);
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $id,
                    'quantity' => $qty,
                    'price' => $menu->price
                ]);
                $total += $menu->price * $qty;
            }
        }

        $order->update(['total'=>$total]);
        return back()->with('success','Commande envoyée');
    }
}
