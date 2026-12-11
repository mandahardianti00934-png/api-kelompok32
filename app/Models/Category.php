<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $table = 'category_product';
    protected $primaryKey = 'id_category';

    protected $fillable = [
        'category_name',
        'description',
    ];

    /**
     * Relasi One-to-Many: Satu kategori memiliki banyak produk.
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'id_category', 'id_category');
    }

    /**
     * Relasi One-to-Many: Satu kategori memiliki banyak kasus forensik AR.
     */
    public function forensicCases(): HasMany
    {
        return $this->hasMany(ForensicCase::class, 'id_category', 'id_category');
    }
}
