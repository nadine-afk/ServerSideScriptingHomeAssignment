<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Motorcycle extends Model
{
    use HasFactory;

    protected $fillable = ['category_id', 'name', 'price', 'image', 'description'];

    //each motorcycle belongs to one category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    //one motorcycle has many orders
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function getRouteKeyName()
    {
        return 'url_name';
    }

    protected static function booted()
    {
        static::saving(function($model){
            $model->url_name = Str::slug($model->name);
        });
    }
}
