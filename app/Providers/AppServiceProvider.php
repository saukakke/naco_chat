<?php
namespace App\Providers;
use App\Services\LogSmsSender;
use App\Services\SmsSender;
use Illuminate\Support\ServiceProvider;
class AppServiceProvider extends ServiceProvider {
 public function register(): void { $this->app->bind(SmsSender::class,LogSmsSender::class); }
 public function boot(): void {}
}
