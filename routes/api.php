<?php
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
* Public: fetch products
*/
Route::get('/products', [ProductApiController::class,'index']);

/*
* Authentication routes for token generation (simple)
*/
Route::post('/sanctum/token', function (Request $request) {
    $request->validate(['email'=>'required|email','password'=>'required']);
    $user = \App\Models\User::where('email',$request->email)->first();
    if(!$user || !\Illuminate\Support\Facades\Hash::check($request->password, $user->password)){
        return response()->json(['message'=>'Invalid credentials'],422);
    }
    $token = $user->createToken('api-token')->plainTextToken;
    return response()->json(['token'=>$token,'user'=>$user]);
});

/*
* Protected: cart operations and placing orders
*/
Route::middleware('auth:sanctum')->group(function(){
    Route::post('/cart/add', [\App\Http\Controllers\Api\CartApiController::class,'add']);
    Route::post('/cart/remove', [\App\Http\Controllers\Api\CartApiController::class,'remove']);
    Route::post('/order/place', [\App\Http\Controllers\Api\OrderApiController::class,'place']);
    Route::get('/orders', [\App\Http\Controllers\Api\OrderApiController::class,'index']);
});

