<?php

namespace App\Services;

use App\Models\ActivationChallenge;
use App\Models\Member;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ActivationService
{
    public function issue(string $serviceNumber,string $phone): void
    {
        $member=Member::query()->where('service_number',$serviceNumber)->where('phone',$phone)->where('status','pending_activation')->first();
        // Generic response is returned by the controller for both existing and unknown membership.
        if (!$member) return;

        $code=(string) random_int(100000,999999);
        DB::transaction(function () use ($member,$phone,$code) {
            ActivationChallenge::query()->where('member_id',$member->id)->whereNull('consumed_at')->update(['consumed_at'=>now()]);
            ActivationChallenge::create(['member_id'=>$member->id,'phone'=>$phone,'code_hash'=>Hash::make($code),'expires_at'=>now()->addMinutes((int)config('naco.otp_ttl',5)),'request_ip'=>request()->ip()]);
            app(SmsSender::class)->send($phone,'Your NACO activation code is '.$code.'. It expires shortly.');
        });
    }

    public function verify(string $serviceNumber,string $phone,string $code,string $password): Member
    {
        return DB::transaction(function () use ($serviceNumber,$phone,$code,$password) {
            $member=Member::query()->where('service_number',$serviceNumber)->where('phone',$phone)->where('status','pending_activation')->lockForUpdate()->first();
            $challenge=$member ? ActivationChallenge::query()->where('member_id',$member->id)->whereNull('consumed_at')->latest()->lockForUpdate()->first() : null;
            if (!$member || !$challenge || $challenge->expires_at->isPast() || $challenge->attempts >= (int)config('naco.otp_max_attempts',5) || !Hash::check($code,$challenge->code_hash)) {
                if ($challenge) $challenge->increment('attempts');
                throw ValidationException::withMessages(['activation'=>'The activation details are invalid or expired.']);
            }
            $challenge->update(['consumed_at'=>now()]);
            $member->forceFill(['password'=>$password,'status'=>'active','phone_verified_at'=>now(),'activated_at'=>now()])->save();
            $member->activationEvents()->create(['event'=>'activated','channel'=>'sms']);
            return $member;
        });
    }
}
