<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\IncompleteOrder;

class IncompleteOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = IncompleteOrder::latest();

        if($request->keyword){
            $query->where('name','like','%'.$request->keyword.'%')
                ->orWhere('phone','like','%'.$request->keyword.'%');
        }

        $show_data = $query->paginate(20);

        return view('backEnd.incomplete_orders.index', compact('show_data'));
    }

    public function show($id)
    {
        $order = IncompleteOrder::findOrFail($id);
        $cartItems = is_array($order->cart) ? $order->cart : [];
        return view('backEnd.incomplete_orders.show', compact('order','cartItems'));
    }

    public function destroy(Request $request)
    {
        $order = IncompleteOrder::findOrFail($request->id);
        $order->delete();
        return redirect()->back()->with('success','Incomplete order deleted.');
    }
}
