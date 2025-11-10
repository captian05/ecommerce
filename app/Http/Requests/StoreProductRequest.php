<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize() { return auth()->check() && auth()->user()->isAdmin(); }

    public function rules()
    {
        return [
            'name'=>'required|string|max:255',
            'description'=>'nullable|string',
            'price'=>'required|numeric|min:0.01',
            'stock_quantity'=>'required|integer|min:0',
        ];
    }
}
