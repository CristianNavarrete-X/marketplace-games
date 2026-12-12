<?php

// Alumnos: Cristian Navarrete - Alejandro Ponce

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = ['user_id','customer_name', 'customer_email', 'total_amount', 'status'];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'order_items')
        ->withPivot('quantity', 'unit_price')
        ->withTimestamps();
    }

   // Usuario que realizó el pedido
   public function user()
   {
    return $this->belongsTo(User::class);
   }

}