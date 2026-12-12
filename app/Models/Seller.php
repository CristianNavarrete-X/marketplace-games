<?php

// Alumnos: Cristian Navarrete - Alejandro Ponce

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seller extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'store_name',
        'user_id'
    ];

    // Usuario al que pertenece el vendedor
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Productos del vendedor
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
