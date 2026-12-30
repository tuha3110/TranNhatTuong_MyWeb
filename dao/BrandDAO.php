<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Brand.php";

class BrandDAO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    public function getAll(): array
    {
        $stmt = $this->conn->query("SELECT * FROM brands ORDER BY id DESC");
        $items = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $items[] = $this->map($row);
        }
        return $items;
    }

    public function getById(int $id): ?Brand
    {
        $stmt = $this->conn->prepare("SELECT * FROM brands WHERE id = :id");
        $stmt->execute(["id" => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $this->map($row) : null;
    }

    public function insert(Brand $brand): bool
    {
        $sql = "INSERT INTO brands (name, slug, description, status)
                VALUES (:name, :slug, :description, :status)";
        return $this->conn->prepare($sql)->execute([
            "name" => $brand->name,
            "slug" => $brand->slug,
            "description" => $brand->description,
            "status" => $brand->status
        ]);
    }

    public function update(Brand $brand): bool
    {
        $sql = "UPDATE brands SET name = :name, slug = :slug,
                description = :description, status = :status WHERE id = :id";
        return $this->conn->prepare($sql)->execute([
            "name" => $brand->name,
            "slug" => $brand->slug,
            "description" => $brand->description,
            "status" => $brand->status,
            "id" => $brand->id
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM brands WHERE id = :id");
        $stmt->execute(["id" => $id]);
        return $stmt->rowCount() > 0;
    }

    private function map(array $row): Brand
    {
        $item = new Brand($row["name"]);
        $item->id = (int)$row["id"];
        $item->slug = $row["slug"];
        $item->description = $row["description"];
        $item->image = $row["image"];
        $item->status = (int)$row["status"];
        $item->createdAt = $row["created_at"];
        $item->updatedAt = $row["updated_at"];
        return $item;
    }
}
