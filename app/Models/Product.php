<?php

namespace App\Models;
use App\Models\Catogary;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name','price','description','category_id'];

    public function category(){
        return $this->belongsTo(Catogary::class,'category_id');
    }
}