<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Brand.php";

class BrandDAO
{
    private PDO $conn;
    public function __construct() { $this->conn = DatabasePDO::getConnection(); }

    public function getAll(): array
    {
        $rows = $this->conn->query("SELECT * FROM brands ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
        return array_map([$this, "map"], $rows);
    }

    public function getById(int $id): ?Brand
    {
        $stmt = $this->conn->prepare("SELECT * FROM brands WHERE id = :id");
        $stmt->execute(["id" => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $this->map($row) : null;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM brands WHERE id = :id");
        $stmt->execute(["id" => $id]);
        return $stmt->rowCount() > 0;
    }

    public function insert(Brand $c): bool
    {
        return $this->conn->prepare("INSERT INTO brands (name, slug, description, status)
            VALUES (:name, :slug, :description, :status)")->execute($this->params($c));
    }

    public function update(Brand $c): bool
    {
        return $this->conn->prepare("UPDATE brands SET name = :name, slug = :slug,
            description = :description, status = :status WHERE id = :id")
            ->execute($this->params($c) + ["id" => $c->id]);
    }

    private function params(Brand $c): array
    {
        return ["name" => $c->name, "slug" => $c->slug,
            "description" => $c->description, "status" => $c->status];
    }

    private function map(array $r): Brand
    {
        $c = new Brand($r["name"]);
        $c->id = (int)$r["id"];
        $c->slug = $r["slug"];
        $c->description = $r["description"];
        $c->image = $r["image"];
        $c->status = (int)$r["status"];
        $c->createdAt = $r["created_at"];
        $c->updatedAt = $r["updated_at"];
        return $c;
    }
}
