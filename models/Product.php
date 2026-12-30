<?php
class Product
{
    public ?string $createdAt = null, $updatedAt = null;
    public ?int $id = null, $brandId = null;
    public int $categoryId = 0, $quantity = 0, $isFeatured = 0, $status = 1;
    public string $name = "";
    public ?string $sku = null, $slug = null, $image = null, $description = null;
    public float $price = 0;
    public ?float $salePrice = null;
}
