<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $fillable = ['user_id','product_id','quantity'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function ownedBy($userId)
    {
        return $this->user_id === $userId;
    }
}
