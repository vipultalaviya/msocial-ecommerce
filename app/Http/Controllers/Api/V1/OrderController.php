<?php

namespace App\Http\Controllers\Api\V1;

use DB;
use Validator;
use Exception;
use Carbon\Carbon;
use App\Models\Cart;
use App\Models\User;
use App\Models\Address;
use App\Models\Offer;
use App\Models\Order;
use App\Models\OrderProduct;
use App\Library\Helper;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Api\V1\Controller;

class OrderController extends Controller
{
    public function orderCheckout(Request $request)
    {
        $user = $this->user;

        $orderSummeries = [];
        $cartAmount = 0;
        foreach ($user->carts()->get() as $cart) {
            $discount = $cart->variation->discount*$cart->variation->price/100;
            $imageData = ($cart->variation->images) ? explode(',', $cart->variation->images) : [];
            $images = [];
            foreach ($imageData as $img) {
                $images[] = asset('products/images/'.$img);
            }

            $orderSummeries[] = [
                'id' => $cart->id,
                'qty' => $cart->qty,
                'price' => $cart->variation->price,
                'discount' => $discount,
                'discountPercentage' => $cart->variation->discount,
                'name' => $cart->product->name,
                'colorName' => $cart->color->name,
                'sizeName' => $cart->size->name,
                'images' => $images
            ];
            $cartAmount += ($cart->variation->price * $cart->qty);
        }

        if(count($orderSummeries) == 0) {
            return response()->json([
                'status' => Helper::ERROR_CODE,
                'message' => 'Please add Item in cart.',
                'data' => [],
            ], Helper::ERROR_CODE);
        }

        return response()->json([
            'status' => Helper::SUCCESS_CODE,
            'data' => [
                'orderSummeries' => $orderSummeries,
                'deliveryCharge' => (string) 0,
                'taxGstPercentage' => (string) 0,
                'taxGstAmount' => (string) 0,
                'cartAmount' => (string) $cartAmount
            ],
        ], Helper::SUCCESS_CODE);
    }

    public function promotionApply(Request $request)
    {
        $user = $this->user;
        $validator = Validator::make($request->all(), [
            'code'=> 'required|exists:offers,code',
        ]);
        if ($validator->fails())  {
            $error = $validator->errors()->all(':message');
            return response()->json([
                'status' => Helper::ERROR_CODE,
                'message' => $error[0],
                'data' => [],
            ], Helper::ERROR_CODE);
        }
        if(!$offer = Offer::active()->where('start_date', '<=', Carbon::now()->toDateString())->where('end_date', '>=', Carbon::now()->toDateString())->where('code', $request->get('code'))->first()) {
            return response()->json([
                'status' => Helper::ERROR_CODE,
                'message' => 'Promotion code has been expired.',
                'data' => [],
            ], Helper::ERROR_CODE);
        }
        // Use One Time Or Multiple Time
        if($offer->use_time == 2) {
            if(Order::where('user_id', $user->id)->where('offer_id', $offer->id)->first()) {
                return response()->json([
                    'status' => Helper::ERROR_CODE,
                    'message' => 'Promotion code has been used already.',
                    'data' => [],
                ], Helper::ERROR_CODE);
            }
        }
        $totalAmount = 0;
        foreach($user->carts()->get() as $cart) {
            $totalAmount += ($cart->variation->price * $cart->qty);
        }
        $discount = ($totalAmount*$offer->discount)/100;

        return response()->json([
            'status' => Helper::SUCCESS_CODE,
            'message' => 'Apply Your Promotion Code Successfully.',
            'data' => [
                'offer' => [
                    'id' => $offer->id,
                    'name'  => $offer->name,
                    'code'  => $offer->code,
                    'discountPercentage'  => (string)$offer->discount,
                    'discountAmount' => round($discount),
                    'description'   => $offer->description ?: "",
                    'image' => $offer->image ? asset('offerImages/'.$offer->image) : ''
                ]
            ],
        ], Helper::SUCCESS_CODE);
    }

    public function orderPlace(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'addressId'=> 'required|exists:addresses,id',
                'offerId'=> 'nullable|exists:offers,id',
                'paymentType' => 'required|numeric|min:1', // 1: COD, 2: OnLine
            ]);

            if ($validator->fails())  {
                $error = $validator->errors()->all(':message');
                return response()->json([
                    'status' => Helper::ERROR_CODE,
                    'message' => $error[0],
                    'data' => [],
                ], Helper::ERROR_CODE);
            }
            $user = $this->user;

            if($user->carts()->count() == 0) {
                return response()->json([
                    'status' => Helper::ERROR_CODE,
                    'message' => 'Please add Item in cart.',
                    'data' => [],
                ], Helper::ERROR_CODE);
            }

            $order = Order::create([
                'user_id' => $user->id,
                'address_id' => $request->get('addressId'),
                'offer_id' => $request->get('offerId') ?: NULL,
                'payment_mode' => 1, // paymentType:~ 1: COD, 2: OnLine
                'payment_status' => 1,
                'status' => ($request->get('paymentType') == 1) ? 3 : 1,
            ]);
            $orderId = $order->id;
            $cartAmount = 0;
            foreach ($user->carts()->get() as $cart) {
                // $discount = $cart->variation->discount*$cart->variation->price/100;
                for($i=0;$i<$cart->qty;$i++) {
                    $orderProduct = new OrderProduct;
                    $orderProduct->order_id = $order->id;
                    $orderProduct->user_id = $user->id;
                    $orderProduct->product_id = $cart->product_id;
                    $orderProduct->variation_id = $cart->variation_id;
                    $orderProduct->purchase_price = $cart->variation->purchase_price;
                    $orderProduct->price = $cart->variation->price;
                    $orderProduct->max_price = $cart->variation->price;
                    $orderProduct->qty = 1;
                    $orderProduct->status = ($request->get('paymentType') == 1) ? 3 : 1;
                    $orderProduct->save();

                    // $cart->variation->qty = $cart->variation->qty - 1;
                    // $cart->variation->save();
                }

                $cartAmount += ($cart->variation->price * $cart->qty);

                $cart->delete();
            }
            $discountPercentage = 0;
            $discountAmount = 0;

            if($request->get('offerId')) {
                $offer = Offer::find($request->get('offerId'));
                $discountPercentage = $offer->discount;
                $discountAmount = round(($cartAmount*$offer->discount)/100);
            }

            $order->cart_amount = $cartAmount;
            $order->total = ($cartAmount - $discountAmount); // minus discount, plus delivery_charge, plus extra charge
            // $order->delivery_charge = $deliverCharge->delivery_charge;
            $order->discount = $discountPercentage;
            $order->discount_amount = $discountAmount;
            $order->save();

            return response()->json([
                'status' => Helper::CREATE_CODE,
                'message' => 'Congratulations Your order has been placed.',
                'data' => [
                    'order' => [
                        'id' => $order->id,
                        'orderAmount' => $order->total,
                        'userName' => $user->name,
                        'email' => $user->email,
                    ]
                ],
            ], Helper::CREATE_CODE);

        } catch (Exception $e) {
            return response()->json([
                'status' => Helper::SERVERERROR,
                'message' => $e->getMessage(),
                'data' => [],
            ], Helper::SERVERERROR); 
        }
    }

    public function orders(Request $request)
    {
        $user = $this->user;
        $getOrders = Order::latest()->with(['orderProducts.variation'])->where('user_id', $user->id)->get();
        $orders = [];

        foreach ($getOrders as $mainOrder) {
            $data['id'] = $mainOrder->orderId();
            $data['orderDate'] = date('d M Y', strtotime($mainOrder->created_at));
            
            $orderProductData = [];
            foreach($mainOrder->orderProducts as $order) {
                $variation = $order->variation;
                $images = explode(',', $variation->images);
                
                $orderProductData[] = [
                    'productName' => $order->product->name,
                    'colorName' => $variation->color->name,
                    'sizeName' => $variation->size->name,
                    'image' => asset('products/images/'.$images[0]),
                    'status' => $order->status,
                    'statusString' => Helper::orderStatus($order->status)
                ];
            }
            $data['orderProducts'] = $orderProductData;
            $orders[] = $data;
        }

        return response()->json([
            'status' => Helper::SUCCESS_CODE,
            'data' => [
                'orders' => $orders
            ],
        ], Helper::SUCCESS_CODE);
    }

    public function orderDetail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id'=> 'nullable|exists:orders,id'
        ]);

        if ($validator->fails())  {
            $error = $validator->errors()->all(':message');
            return response()->json([
                'status' => Helper::ERROR_CODE,
                'message' => $error[0],
                'data' => [],
            ], Helper::ERROR_CODE);
        }
        $user = $this->user;

        if(!$order = Order::latest()->with(['orderProducts.variation'])->where('user_id', $user->id)->find($request->get('id'))) {
            return response()->json([
                'status' => Helper::NOTFOUND,
                'message' => 'Invalid Selected id.',
                'data' => [],
            ], Helper::NOTFOUND);
        }

        $orderProductData = [];
        foreach($order->orderProducts as $subOrder) {
            $variation = $subOrder->variation;
            $images = [];
            foreach (explode(',', $variation->images) as $img) {
                $images[] = asset('products/images/'.$img);
            }
            $orderProductData[] = [
                'productId' => $subOrder->product->id,
                'variationId' => $variation->id,
                'productName' => $subOrder->product->name,
                'colorName' => $variation->color->name,
                'sizeName' => $variation->size->name,
                'images' => $images,
                'status' => $subOrder->status,
                'statusString' => Helper::orderStatus($subOrder->status)
            ];
        }

        return response()->json([
            'status' => Helper::SUCCESS_CODE,
            'data' => [
                'order' => [
                    'id' => $order->id,
                    'generatedOrderId' => $order->orderId(),
                    'orderDate' => date('d M Y', strtotime($order->created_at)),
                    'orderStatus' => $order->status,
                    'orderStatusString' => Helper::orderStatus($order->status),
                    'total' => $order->total,
                    'discount' => $order->discount_amount,
                    'extra_charges' => $order->extra_charges,
                    'delivery_charge' => $order->delivery_charge,
                    'orderProductData' => $orderProductData
                ]
            ],
        ], Helper::SUCCESS_CODE);

    }
}