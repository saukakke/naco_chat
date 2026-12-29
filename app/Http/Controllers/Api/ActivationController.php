<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Services\ActivationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
class ActivationController extends Controller
{
    public function requestOtp(Request $request,ActivationService $activation)
    {
        $data=$request->validate(['service_number'=>'required|string|max:32','phone'=>'required|string|max:24']);
        $key='naco-otp:'.sha1($request->ip().'|'.$data['phone']);
        if (RateLimiter::tooManyAttempts($key,3)) return response()->json(['message'=>'If the supplied details match an eligible record, an activation code will be sent.'],202);
        RateLimiter::hit($key,300);
        $activation->issue($data['service_number'],$data['phone']);
        return response()->json(['message'=>'If the supplied details match an eligible record, an activation code will be sent.'],202);
    }

    public function verify(Request $request,ActivationService $activation)
    {
        $data=$request->validate(['service_number'=>'required|string|max:32','phone'=>'required|string|max:24','code'=>'required|digits:6','password'=>'required|string|min:12|confirmed']);
        try {
            $member=$activation->verify($data['service_number'],$data['phone'],$data['code'],$data['password']);
        } catch (ValidationException $exception) { throw $exception; }
        return response()->json(['message'=>'Activation successful.','token'=>$member->createToken('member-device')->plainTextToken]);
    }
}
