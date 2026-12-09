<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'category_product';
    protected $primaryKey = 'id_category';

    protected $fillable = [
        'category_name',
        'description',
    ];
}