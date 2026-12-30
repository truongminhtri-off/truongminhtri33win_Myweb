<?php
class ProductDAO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    private function mapRow(array $row): Product
    {
        $product = new Product($row["name"]);
        $product->id = (int)$row["id"];
        $product->categoryId = (int)$row["category_id"];
        $product->brandId = $row["brand_id"] !== null ? (int)$row["brand_id"] : null;
        $product->sku = $row["sku"];
        $product->slug = $row["slug"];
        $product->price = (float)$row["price"];
        $product->salePrice = $row["sale_price"] !== null ? (float)$row["sale_price"] : null;
        $product->quantity = (int)$row["quantity"];
        $product->image = $row["image"];
        $product->description = $row["description"];
        $product->isFeatured = (int)$row["is_featured"];
        $product->status = (int)$row["status"];
        $product->createdAt = $row["created_at"] ?? null;
        $product->updatedAt = $row["updated_at"] ?? null;
        $product->categoryName = $row["category_name"] ?? null;
        $product->brandName = $row["brand_name"] ?? null;
        return $product;
    }

    public function getById(int $id): ?Product
    {
        $sql = "SELECT p.*, c.name AS category_name, b.name AS brand_name
                FROM products p
                JOIN categories c ON p.category_id = c.id
                LEFT JOIN brands b ON p.brand_id = b.id
                WHERE p.id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(["id" => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $this->mapRow($row) : null;
    }

    public function isDuplicate(string $field, string $value, int $excludeId = 0): bool
    {
        if (!in_array($field, ["sku", "slug"], true) || $value === "") {
            return false;
        }
        $sql = "SELECT COUNT(*) FROM products WHERE $field = :val AND id != :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(["val" => $value, "id" => $excludeId]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function insert(Product $product): bool
    {
        $sql = "INSERT INTO products (name, sku, slug, category_id, brand_id, price, sale_price, quantity, image, description, is_featured, status)
                VALUES (:name, :sku, :slug, :category_id, :brand_id, :price, :sale_price, :quantity, :image, :description, :is_featured, :status)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            "name"        => $product->name,
            "sku"         => $product->sku,
            "slug"        => $product->slug,
            "category_id" => $product->categoryId,
            "brand_id"    => $product->brandId,
            "price"       => $product->price,
            "sale_price"  => $product->salePrice,
            "quantity"    => $product->quantity,
            "image"       => $product->image,
            "description" => $product->description,
            "is_featured" => $product->isFeatured,
            "status"      => $product->status
        ]);
    }

    public function update(Product $product): bool
    {
        $sql = "UPDATE products SET
                    name = :name,
                    sku = :sku,
                    slug = :slug,
                    category_id = :category_id,
                    brand_id = :brand_id,
                    price = :price,
                    sale_price = :sale_price,
                    quantity = :quantity,
                    image = :image,
                    description = :description,
                    is_featured = :is_featured,
                    status = :status
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            "name"        => $product->name,
            "sku"         => $product->sku,
            "slug"        => $product->slug,
            "category_id" => $product->categoryId,
            "brand_id"    => $product->brandId,
            "price"       => $product->price,
            "sale_price"  => $product->salePrice,
            "quantity"    => $product->quantity,
            "image"       => $product->image,
            "description" => $product->description,
            "is_featured" => $product->isFeatured,
            "status"      => $product->status,
            "id"          => $product->id
        ]);
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM products WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(["id" => $id]);
        return $stmt->rowCount() > 0;
    }

    public function countProducts(string $keyword = "", int $categoryId = 0, int $brandId = 0, string $status = ""): int
    {
        $sql = "SELECT COUNT(*) FROM products p WHERE 1 = 1";
        $params = [];

        if ($keyword !== "") {
            $sql .= " AND (p.name LIKE :name OR p.sku LIKE :sku)";
            $params["name"] = "%" . $keyword . "%";
            $params["sku"]  = "%" . $keyword . "%";
        }
        if ($categoryId > 0) {
            $sql .= " AND p.category_id = :category_id";
            $params["category_id"] = $categoryId;
        }
        if ($brandId > 0) {
            $sql .= " AND p.brand_id = :brand_id";
            $params["brand_id"] = $brandId;
        }
        if (in_array($status, ["0", "1"], true)) {
            $sql .= " AND p.status = :status";
            $params["status"] = (int)$status;
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public function search(string $keyword = "", int $categoryId = 0, int $brandId = 0, string $status = "", string $sort = "newest", int $limit = 10, int $offset = 0): array
    {
        $sql = "SELECT p.*, c.name AS category_name, b.name AS brand_name
                FROM products p
                JOIN categories c ON p.category_id = c.id
                LEFT JOIN brands b ON p.brand_id = b.id
                WHERE 1 = 1";
        $params = [];

        if ($keyword !== "") {
            $sql .= " AND (p.name LIKE :name OR p.sku LIKE :sku)";
            $params["name"] = "%" . $keyword . "%";
            $params["sku"]  = "%" . $keyword . "%";
        }
        if ($categoryId > 0) {
            $sql .= " AND p.category_id = :category_id";
            $params["category_id"] = $categoryId;
        }
        if ($brandId > 0) {
            $sql .= " AND p.brand_id = :brand_id";
            $params["brand_id"] = $brandId;
        }
        if (in_array($status, ["0", "1"], true)) {
            $sql .= " AND p.status = :status";
            $params["status"] = (int)$status;
        }

        $sortOptions = [
            "newest"     => "p.id DESC",
            "name_asc"   => "p.name ASC",
            "name_desc"  => "p.name DESC",
            "price_asc"  => "p.price ASC",
            "price_desc" => "p.price DESC",
            "stock_desc" => "p.quantity DESC"
        ];
        $orderBy = $sortOptions[$sort] ?? "p.id DESC";
        $sql .= " ORDER BY " . $orderBy . " LIMIT :limit OFFSET :offset";

        $stmt = $this->conn->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(":" . $key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->bindValue(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindValue(":offset", $offset, PDO::PARAM_INT);
        $stmt->execute();

        $products = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $products[] = $this->mapRow($row);
        }
        return $products;
    }
}
