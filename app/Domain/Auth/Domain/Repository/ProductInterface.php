<?php

namespace App\Domain\Auth\Domain\Repository;

use App\Domain\Auth\Domain\Entity\ProductEntity;
use App\Models\ProductModel;
use App\Http\Requests\ProductRequest;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;


interface ProductInterface{
    public function get(Request $request): LengthAwarePaginator;
    public function show(string $id) :ProductModel;
    public function store(ProductRequest $productRequest): ProductModel;
    public function update(ProductRequest $productRequest, string $id) :ProductModel;
    public function destroy(string $id): bool;
}