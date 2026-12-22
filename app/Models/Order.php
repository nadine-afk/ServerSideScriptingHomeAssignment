<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = ['motorcycle_id', 'customer_name', 'email', 'quantity', 'age', 'total_price'];

    //each order belongs to one motorcycle
    public function motorcycle()
    {
        return $this->belongsTo(Motorcycle::class);
    }
}
