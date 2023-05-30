<?php

namespace App\Http\Controllers\Admin;

use Auth;
use App\Models\Order;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', ['user' => Auth::user()]);
    }

    public function users()
    {
        return view('admin.user.list', ['users' => User::latest()->paginate(10)]);
    }

    public function orders()
    {
        return view('admin.order.list', ['orders' => Order::latest()->paginate(10)]);
    }

    public function orderDetail($id)
    {
    	if(!$order = Order::with(['orderProducts.variation', 'user'])->find($id)) {
			return redirect()->back()->with('error', 'Invalid Selected Id');
		}

		return view('admin.order.detail', [
			'order' => $order
		]);
    }

    public function statusChange(Request $request, $id)
	{
		if(!$order = Order::with(['orderProducts.variation', 'user'])->find($id)) {
			return redirect()->back()->with('error', 'Invalid Selected Id');
		}
		if($request->get('status')) {
			$order->status = $request->get('status');
			if($order->payment_mode == 1 && $request->get('status') == 6) {
				$order->payment_status = 2;	
			}
			
			$order->save();
			
			foreach ($order->orderProducts as $key => $orderProduct) {
				$orderProduct->status = $request->get('status');
				$orderProduct->save();

				/*if($orderProduct->variation->qty > 0) {
					# variavtion
					$orderProduct->variation->qty = $orderProduct->variation->qty - $orderProduct->qty;
		            $orderProduct->variation->save();
				}*/
			}
			$user = $order->user;
		}
		
		return redirect()->back()->with('success', 'Successfully change order status');
	}
}
