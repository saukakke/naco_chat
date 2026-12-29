<?php
namespace App\Services;
use Illuminate\Support\Facades\Log;
class LogSmsSender implements SmsSender {
 public function send(string $phone,string $message): void { Log::info('NACO SMS queued',['phone'=>$phone,'message'=>$message]); }
}
