<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/User.php";

class UserDAO
{
    private PDO $conn;
    public function __construct() { $this->conn = DatabasePDO::getConnection(); }

    public function getAll(): array
    {
        $rows = $this->conn->query("SELECT * FROM users ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
        return array_map([$this, "map"], $rows);
    }

    public function getById(int $id): ?User
    {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute(["id" => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $this->map($row) : null;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = :id");
        $stmt->execute(["id" => $id]);
        return $stmt->rowCount() > 0;
    }

    public function insert(User $u): bool
    {
        return $this->conn->prepare("INSERT INTO users (fullname, username, email, password_hash, phone, address, role, status)
            VALUES (:fullname, :username, :email, :hash, :phone, :address, :role, :status)")
            ->execute($this->params($u));
    }

    public function update(User $u): bool
    {
        return $this->conn->prepare("UPDATE users SET fullname = :fullname, username = :username, email = :email,
            password_hash = :hash, phone = :phone, address = :address, role = :role, status = :status WHERE id = :id")
            ->execute($this->params($u) + ["id" => $u->id]);
    }

    private function params(User $u): array
    {
        return ["fullname" => $u->fullname, "username" => $u->username, "email" => $u->email,
            "hash" => $u->passwordHash, "phone" => $u->phone, "address" => $u->address,
            "role" => $u->role, "status" => $u->status];
    }

    private function map(array $r): User
    {
        $u = new User();
        $u->id = (int)$r["id"];
        foreach (["fullname", "username", "email", "phone", "address", "role"] as $k) $u->$k = $r[$k];
        $u->passwordHash = $r["password_hash"];
        $u->status = (int)$r["status"];
        $u->createdAt = $r["created_at"];
        $u->updatedAt = $r["updated_at"];
        $u->avatar = $r["avatar"];
        return $u;
    }
}
