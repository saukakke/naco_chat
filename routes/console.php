<?php
use Illuminate\Support\Facades\Artisan;
Artisan::command('naco:status', function () { $this->info('NACO Phase 1 foundation is installed.'); })->purpose('Display NACO application status');
