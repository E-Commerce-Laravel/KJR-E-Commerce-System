<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Slide;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $slides = Slide::all();
        return view('user.index', compact('slides'));
    }

    public function orders()
    {
        $orders = Order::where('user_id', Auth::user()->id)->orderBy('created_at', 'DESC')->paginate(10);
        return view('user.orders', compact('orders'));
    }

    public function order_details($order_id)
    {
        $orders = Order::where('user_id', Auth::user()->id)->where('id', $order_id)->first();
        if ($orders) {
            $orderItems = OrderItem::where('order_id', $orders->id)->orderBy('id')->paginate(12);
            $transaction = Transaction::where('order_id', $orders->id)->first();
            return view('user.order-details', compact('orders', 'orderItems', 'transaction'));
        } else {
            return redirect()->route('login');
        }
    }
    public function order_cancel(Request $request)
    {
        $order = Order::find($request->order_id);
        $order->status = "canceled";
        $order->canceled_date = Carbon::now();
        $order->save();
        return back()->with('status', 'Order has been canceled successfully.');
    }
}
