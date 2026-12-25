<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    //one category has many motorcycles
    public function motorcycles()
    {
        return $this->hasMany(Motorcycle::class);
    }

    //thisis to use the url_nameinstead of ids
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
