<?php
use Illuminate\Support\Facades\Route;
Route::get('/',fn () => response()->json(['application'=>'NACO Membership','phase'=>'1 foundation']));
