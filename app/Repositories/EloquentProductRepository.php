<?php

namespace App\Repositories;

use App\Models\Product;

class EloquentProductRepository implements ProductRepositoryInterface
{
    public function getAll() {
        return Product::all();
    }

    public function create(array $data) {
        return Product::create($data);
    }
}
