<?php

namespace App\Library;

class Helper 
{
	const ERROR_CODE = 422, SUCCESS_CODE = 200, UNAUTHORIZED = 401, FORBIDDEN = 403, NOTFOUND = 404, SERVERERROR = 500, CREATE_CODE = 201;

	public static function orderStatus($id = null)
    {
        $status = [
            1 => 'Order Checkout',
            // 2 => 'Order Placed',
            3 => 'Order Success',
            4 => 'Delivery Boy Pickup Order',
            5 => 'Delivery Boy To Customer',
            6 => 'Delivered',
            7 => 'Return',
            8 => 'Cancelled',
        ];

        if($id) {
            return $status[$id];
        }
        
        return $status;
    }

    public static function paymentMode($id = null)
    {
        $status = [
            2 => 'Debit Card',
            3 => 'Net Banking',
            107 => 'UPI',
            1 => 'COD',
        ];

        if($id) {
            return $status[$id];
        }
        
        return $status;
    }
}

