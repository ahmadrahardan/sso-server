<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:api')->get('/me', function (Request $r) {
    $u = $r->user();
    return ['id'=>$u->id,'name'=>$u->name,'email'=>$u->email];
});
