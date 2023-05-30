<?php

namespace App\Http\Controllers\Api\V1;

use DB;
use Validator;
use Exception;
use App\Models\User;
use App\Models\Address;
use App\Library\Helper;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Api\V1\Controller;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $user = $this->user;
        return response()->json([
            'status' => Helper::SUCCESS_CODE,
            'data' => [
                'user' => [
                    'name' => $user->name,
                    'email' => $user->email,
                    'mobile' => $user->mobile,
                    'gender' => $user->gender,
                    'birth_date' => $user->birth_date,
                    'image' => "",
                ]
            ],
        ], Helper::SUCCESS_CODE);
    }

    public function profileUpdate(Request $request)
    {
        $user = $this->user;
        $validator = Validator::make($request->all(), [
            'name'=> 'required',
            'gender'=> 'required|in:1,2',
            // 'image' => 'nullable|image',
            'email'=> ['required',
                'email',
                Rule::unique('users')->ignore($user->id),
            ],
            'mobile' => 'required|numeric',
            'birth_date' => 'nullable|date'
        ]);

        if ($validator->fails()) {
            $error = $validator->errors()->all(':message');
            return response()->json([
                'status' => Helper::ERROR_CODE,
                'message' => $error[0],
                'data' => [],
            ], Helper::ERROR_CODE);
        }

        $user->name = $request->get('name');
        $user->email = $request->get('email');
        $user->mobile = $request->get('mobile');
        $user->gender = $request->get('gender') ?: 0;
        $user->birth_date = date('Y-m-d',strtotime($request->get('birth_date'))) ?: NULL;
        $user->save();

        return response()->json([
            'status' => Helper::SUCCESS_CODE,
            'message' => 'Successfully Profile Updated.',
            'data' => [],
        ], Helper::SUCCESS_CODE);
    }

    public function changePassword(Request $request)
    {
        $user = $this->user;
        $validator = Validator::make($request->all(), [
            'oldPassword' => 'required',
            'newPassword' => 'required|min:6|same:confirmPassword',
            'confirmPassword' => 'required|min:6'
        ]);

        if ($validator->fails()) {
            $error = $validator->errors()->all(':message');
            return response()->json([
                'status' => Helper::ERROR_CODE,
                'message' => $error[0],
                'data' => [],
            ], Helper::ERROR_CODE);
        }

        if (\Hash::check($request->get('oldPassword'), $user->password)) {
            $user->password = bcrypt($request->get('newPassword'));
            $user->save();
            
            return response()->json([
                'status' => Helper::SUCCESS_CODE,
                'message' => 'Password has been changed successfully.',
                'data' => [],
            ], Helper::SUCCESS_CODE);
        } else {
            return response()->json([
                'status' => Helper::ERROR_CODE,
                'message' => 'Invalid Old Password.',
                'data' => [],
            ], Helper::ERROR_CODE);
        }
    }

    public function logout()
    {
        \Auth::logout();
        return $response = [
            'status' => Helper::SUCCESS_CODE,
            'message' => 'Logout Successfully.',
            'data' => [],
        ];
    }

    public function addresses()
    {
        $addresses = $this->user->addresses()->get()->map(function($address) {
            return [
                'id' => $address->id,
                'name' => $address->name,
                'mobile' => $address->mobile,
                'address' => $address->address,
                'address_1' => $address->address_1 ?: '',
                'city' => $address->city,
                'state' => $address->state,
                // 'country' => $address->country,
                'pincode' => $address->pincode,
                'landmark' => $address->landmark ?: '',
                'default' => $address->default,
                'type' => $address->type,
            ];
        });
        
        return response()->json([
            'status' => Helper::SUCCESS_CODE,
            'data' => [
                'addresses' => $addresses
            ]
        ], Helper::SUCCESS_CODE);
    }

    public function addressCreate(Request $request)
    {
        DB::beginTransaction();
        try {
            $user = $this->user;
            $validator = Validator::make($request->all(), [
                'name'=> 'required',
                'mobile' => 'required|numeric',
                'address' => 'required',
                'address1' => 'required',
                'landmark' => 'required',
                'pincode' => 'required|numeric',
                'city' => 'required',
                'state' => 'required',
                'type'=> 'required|in:1,2',
            ]);

            if ($validator->fails()) {
                $error = $validator->errors()->all(':message');
                DB::rollback();
                return response()->json([
                    'status' => Helper::ERROR_CODE,
                    'message' => $error[0],
                    'data' => [],
                ], Helper::ERROR_CODE);
            }

            Address::create([
                'user_id' => $user->id,
                'name' => $request->get('name'),
                'mobile' => $request->get('mobile'),
                'address' => $request->get('address'),
                'address_1' => $request->get('address1'),
                'landmark' => $request->get('landmark'),
                'pincode' => $request->get('pincode'),
                'city' => $request->get('city'),
                'state' => $request->get('state'),
                'type' => $request->get('type'),
            ]);
            DB::commit();
            return response()->json([
                'status' => Helper::CREATE_CODE,
                'message' => 'Address has been Created Successfully.',
                'data' => [],
            ], Helper::CREATE_CODE);
        } catch (Exception $e) {
            DB::rollback();
            return response()->json([
                'status' => Helper::SERVERERROR,
                'message' => $e->getMessage(),
                'data' => [],
            ], Helper::SERVERERROR); 
        }
    }

    public function address(Request $request)
    {
        try {
            $user = $this->user;
            $validator = Validator::make($request->all(), [
                'id'=> 'required|numeric',
            ]);

            if ($validator->fails()) {
                $error = $validator->errors()->all(':message');
                return response()->json([
                    'status' => Helper::ERROR_CODE,
                    'message' => $error[0],
                    'data' => [],
                ], Helper::ERROR_CODE);
            }

            if(!$address = $this->user->addresses()->where('id', $request->get('id'))->first()) {
                return response()->json([
                    'status' => Helper::NOTFOUND,
                    'message' => "Invalid Selected id.",
                    'data' => [],
                ], Helper::NOTFOUND);   
            }

            
            return response()->json([
                'status' => Helper::SUCCESS_CODE,
                'data' => [
                    'address' => [
                        'id' => $address->id,
                        'name' => $address->name,
                        'mobile' => $address->mobile,
                        'address' => $address->address,
                        'address_1' => $address->address_1 ?: '',
                        'city' => $address->city,
                        'state' => $address->state,
                        // 'country' => $address->country,
                        'pincode' => $address->pincode,
                        'landmark' => $address->landmark ?: '',
                        'default' => $address->default,
                        'type' => $address->type,
                    ]
                ]
            ], Helper::SUCCESS_CODE);

        } catch (Exception $e) {
            return response()->json([
                'status' => Helper::SERVERERROR,
                'message' => $e->getMessage(),
                'data' => [],
            ], Helper::SERVERERROR); 
        }
    }

    public function addressUpdate(Request $request)
    {
        try {
            $user = $this->user;
            $validator = Validator::make($request->all(), [
                'id'=> 'required|numeric',
                'name'=> 'required',
                'mobile' => 'required|numeric',
                'address' => 'required',
                'address1' => 'required',
                'landmark' => 'required',
                'pincode' => 'required|numeric',
                'city' => 'required',
                'state' => 'required',
                'type'=> 'required|in:1,2',
            ]);

            if ($validator->fails()) {
                $error = $validator->errors()->all(':message');
                return response()->json([
                    'status' => Helper::ERROR_CODE,
                    'message' => $error[0],
                    'data' => [],
                ], Helper::ERROR_CODE);
            }

            if(!$address = $this->user->addresses()->where('id', $request->get('id'))->first()) {
                return response()->json([
                    'status' => Helper::NOTFOUND,
                    'message' => "Invalid Selected id.",
                    'data' => [],
                ], Helper::NOTFOUND);   
            }

            $address->name = $request->get('name');
            $address->mobile = $request->get('mobile');
            $address->address = $request->get('address');
            $address->address_1 = $request->get('address1');
            $address->city = $request->get('city'); 
            $address->state = $request->get('state');
            $address->pincode = $request->get('pincode');
            $address->landmark = $request->get('landmark');
            $address->type = $request->get('type');
            $address->save();

            return response()->json([
                'status' => Helper::SUCCESS_CODE,
                'message' => 'Address has been Updated Successfully.',
                'data' => []
            ], Helper::SUCCESS_CODE);

        } catch (Exception $e) {
            return response()->json([
                'status' => Helper::SERVERERROR,
                'message' => $e->getMessage(),
                'data' => [],
            ], Helper::SERVERERROR); 
        }
    }

    public function deleteAddress(Request $request)
    {
        try {
            $user = $this->user;
            $validator = Validator::make($request->all(), [
                'id'=> 'required|numeric',
            ]);

            if ($validator->fails()) {
                $error = $validator->errors()->all(':message');
                return response()->json([
                    'status' => Helper::ERROR_CODE,
                    'message' => $error[0],
                    'data' => [],
                ], Helper::ERROR_CODE);
            }

            if(!$address = $this->user->addresses()->where('id', $request->get('id'))->first()) {
                return response()->json([
                    'status' => Helper::NOTFOUND,
                    'message' => "Invalid Selected id.",
                    'data' => [],
                ], Helper::NOTFOUND);   
            }

            $address->delete();

            return response()->json([
                'status' => Helper::SUCCESS_CODE,
                'message' => 'Successfully Deleted Address.',
                'data' => []
            ], Helper::SUCCESS_CODE);

        } catch (Exception $e) {
            return response()->json([
                'status' => Helper::SERVERERROR,
                'message' => $e->getMessage(),
                'data' => [],
            ], Helper::SERVERERROR); 
        }
    }

    public function selectDefaultAddress(Request $request)
    {
        try {
            $user = $this->user;
            $validator = Validator::make($request->all(), [
                'id'=> 'required|numeric',
            ]);

            if ($validator->fails()) {
                $error = $validator->errors()->all(':message');
                return response()->json([
                    'status' => Helper::ERROR_CODE,
                    'message' => $error[0],
                    'data' => [],
                ], Helper::ERROR_CODE);
            }

            if(!$address = $this->user->addresses()->where('id', $request->get('id'))->first()) {
                return response()->json([
                    'status' => Helper::NOTFOUND,
                    'message' => "Invalid Selected id.",
                    'data' => [],
                ], Helper::NOTFOUND);   
            }

            if ($address->default == 1) {
                $address->default = 0;
                $address->save();
                return response()->json([
                    'status' => Helper::SUCCESS_CODE,
                    'message' => 'Successfully remove Default Address.',
                    'data' => []
                ], Helper::SUCCESS_CODE);   
            }

            foreach($this->user->addresses as $defaultAddress) {
                $defaultAddress->default = 0;
                $defaultAddress->save();
            }
            
            $address->default = 1;
            $address->save();

            return response()->json([
                'status' => Helper::SUCCESS_CODE,
                'message' => 'Successfully Set Default Address.',
                'data' => []
            ], Helper::SUCCESS_CODE);

        } catch (Exception $e) {
            return response()->json([
                'status' => Helper::SERVERERROR,
                'message' => $e->getMessage(),
                'data' => [],
            ], Helper::SERVERERROR); 
        }
    }
}
