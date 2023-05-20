<?php

namespace App\Http\Controllers\Api\V1;

use DB;
use Mail;
use Validator;
use Exception;
use App\Models\User;
use App\Models\UserOtp;
use App\Library\Helper;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mobile' => 'required|numeric|exists:users,mobile'
        ]);
        if ($validator->fails()) {
            $error = $validator->errors()->all(':message');
            return response()->json([
                'status' => Helper::ERROR_CODE,
                'message' => $error[0],
                'data' => []
            ], Helper::ERROR_CODE);
        } else {
            if ($user = User::where('mobile', $request->get('mobile'))->first()) {
                $otp = mt_rand(1111, 9999);
                UserOtp::create([
                    'mobile' => $request->get('mobile'),
                    'otp' => $otp
                ]);

                return response()->json([
                    'status' => Helper::SUCCESS_CODE,
                    'message' => 'Successfully Login.'.$otp,
                    'data' => [],
                ], Helper::SUCCESS_CODE); 
            } else {
                return response()->json([
                    'status' => Helper::ERROR_CODE,
                    'message' => 'Invalid Password.',
                    'data' => []
                ], Helper::ERROR_CODE);
            }
        }
    }

    /**
     * { New User Register }
     *
     * @param  \Illuminate\Http\Request  $request  The request
     *
     * @return <type> (New User Register)
     */
    public function register(Request $request)
    {
        DB::beginTransaction();
        try {
            $validator = Validator::make($request->all(), [
                'name'=> 'required',
                'email'=> 'required|email|unique:users,email',
                'mobile' => 'required|numeric',
                'password' => 'required',
                'device' => 'required|numeric|in:1,2',
                'loginType' => 'required|numeric|in:1,2,3',
                'fcmToken' => 'nullable',
            ]);

            if ($validator->fails()) {
                $error = $validator->errors()->all(':message');
                DB::rollback();
                return response()->json([
                    'status' => Helper::ERROR_CODE,
                    'message' => $error[0],
                    'data' => []
                ], Helper::ERROR_CODE);
            } else {
                $user = User::create([
                    'name' => $request->get('name'),
                    'email'      => $request->get('email'),
                    'mobile'     => $request->get('mobile'),
                    'password'   => bcrypt($request->get('password')),
                    'fcm_token'  => $request->get('fcmToken') ?: NULL,
                    'device_id' => $request->get('device') ?: 1,
                    'login_type' => $request->get('loginType') ?: 1,
                ]);
                $otp = mt_rand(1111, 9999);
                UserOtp::create([
                    'mobile' => $request->get('mobile'),
                    'otp' => $otp
                ]);

                DB::commit();
                return response()->json([
                    'status' => Helper::CREATE_CODE,
                    'message' => 'Successfully Registered.'.$otp,
                    'data' => [
                        /*'token' => $user->generateApiToken($user),
                        'user' => [
                            'name' => $user->name,
                            'email' => $user->email,
                            'mobile' => $user->mobile,
                        ],*/
                    ],
                ], Helper::CREATE_CODE);
            }
        } catch (Exception $e) {
            DB::rollback();
            return response()->json([
                'status' => Helper::SERVERERROR,
                'message' => $e->getMessage(),
                'data' => [],
            ], Helper::SERVERERROR); 
        }
    }

    public function checkOtp(Request $request)
    {
        DB::beginTransaction();
        try {
            $validator = Validator::make($request->all(), [
                'mobile' => 'required|numeric|exists:user_otps,mobile',
                'otp' => 'required|numeric',
            ]);
            if ($validator->fails()) {
                $error = $validator->errors()->all(':message');
                DB::rollback();
                return response()->json([
                    'status' => Helper::ERROR_CODE,
                    'message' => $error[0],
                    'data' => []
                ], Helper::ERROR_CODE);
            } else {
                if (!$otp = UserOtp::where('mobile', $request->mobile)->where('otp', $request->otp)->first()) {
                    return response()->json([
                        'status' => Helper::NOTFOUND,
                        'message' => "Invalid OTP",
                        'data' => []
                    ], Helper::NOTFOUND);
                }
                $otp->delete();
                DB::commit();
                $user = User::where('mobile', $request->mobile)->first();
                return response()->json([
                    'status' => Helper::SUCCESS_CODE,
                    'data' => [
                        'token' => $user->generateApiToken($user),
                        'user' => [
                            'name' => $user->name,
                            'email' => $user->email,
                            'mobile' => $user->mobile,
                        ],
                    ],
                ], Helper::SUCCESS_CODE);
            }
        } catch (Exception $e) {
            DB::rollback();
            return response()->json([
                'status' => Helper::SERVERERROR,
                'message' => $e->getMessage(),
                'data' => [],
            ], Helper::SERVERERROR); 
        }
    }

    public function forgotPassword(Request $request)
    {
        DB::beginTransaction();
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|exists:users,email',
            ]);

            if ($validator->fails()) {
                $error = $validator->errors()->all(':message');
                DB::rollback();
                return response()->json([
                    'status' => Helper::ERROR_CODE,
                    'message' => $error[0],
                    'data' => [],
                ], Helper::ERROR_CODE);
            } else {
                if ($user = User::active()->where('email', $request->get('email'))->first()) {

                    $token = rand(111111, 999999);
                    $user->password = bcrypt($token);
                    $user->save();

                    Mail::send('emails.forgot-password', [
                        'name' => $user->name,
                        'password' => $token
                    ], function ($message) use ($user) {
                        $message->from('selfso@gmail.com', 'Selfso')
                            ->subject('Reset account')
                            ->to($user->email, $user->name);
                    });
                    DB::commit();
                    return response()->json([
                        'status' => Helper::SUCCESS_CODE,
                        'message' => 'Please Check Your Mail',
                        'data' => [],
                    ], Helper::SUCCESS_CODE);
                }
                DB::rollback();
                return response()->json([
                    'status' => Helper::ERROR_CODE,
                    'message' => 'Invalid Email.',
                    'data' => [],
                ], Helper::ERROR_CODE);
            }
        } catch (Exception $e) {
            DB::rollback();
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], Helper::ERROR_CODE); 
        }
    }
}
