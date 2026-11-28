<?php

namespace App\Services;

use App\Models\Product;

class ProductService
{
    public function findAll()
    {
        return Product::all();
    }
}
