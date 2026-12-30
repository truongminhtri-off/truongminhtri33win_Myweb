<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Product.php";

class ProductDAO
{
    private PDO $conn;
    public function __construct() { $this->conn = DatabasePDO::getConnection(); }

    public function getAll(): array
    {
        $rows = $this->conn->query("SELECT * FROM products ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
        return array_map(function (array $r): Product {
            $p = new Product();
            $p->id = (int)$r["id"];
            $p->name = $r["name"];
            $p->price = (float)$r["price"];
            $p->quantity = (int)$r["quantity"];
            $p->status = (int)$r["status"];
            $p->categoryId = (int)$r["category_id"];
            $p->brandId = $r["brand_id"] === null ? null : (int)$r["brand_id"];
            $p->salePrice = $r["sale_price"] === null ? null : (float)$r["sale_price"];
            $p->isFeatured = (int)$r["is_featured"];
            foreach (["sku", "slug", "image", "description"] as $k) $p->$k = $r[$k];
            $p->createdAt = $r["created_at"];
            $p->updatedAt = $r["updated_at"];
            return $p;
        }, $rows);
    }
}
