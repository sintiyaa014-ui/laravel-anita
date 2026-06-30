<?php

namespace App\UseCases;

use App\Repositories\ProductRepositoryInterface;

class CreateProductUseCase
{
    protected $productRepository;

    public function __construct(ProductRepositoryInterface $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    public function execute(array $data)
    {
        // Di sini Anda bisa menambahkan logika bisnis tambahan, 
        // misalnya validasi atau perhitungan sebelum data disimpan.
        return $this->productRepository->create($data);
    }
}