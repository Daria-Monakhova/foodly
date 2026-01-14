<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    protected $fillable = [
    'name', 
    'description', 
    'instructions', 
    'cook_time',
    'servings',
    'image_url',
    'category_id'
];
    
}
