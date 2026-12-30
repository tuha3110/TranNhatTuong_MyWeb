<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Category.php";

class CategoryDAO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    public function getAll(): array
    {
        $stmt = $this->conn->query("SELECT * FROM categories ORDER BY id DESC");
        $items = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $items[] = $this->map($row);
        }
        return $items;
    }

    public function getById(int $id): ?Category
    {
        $stmt = $this->conn->prepare("SELECT * FROM categories WHERE id = :id");
        $stmt->execute(["id" => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $this->map($row) : null;
    }

    public function insert(Category $category): bool
    {
        $sql = "INSERT INTO categories (name, slug, description, status)
                VALUES (:name, :slug, :description, :status)";
        return $this->conn->prepare($sql)->execute([
            "name" => $category->name,
            "slug" => $category->slug,
            "description" => $category->description,
            "status" => $category->status
        ]);
    }

    public function update(Category $category): bool
    {
        $sql = "UPDATE categories SET name = :name, slug = :slug,
                description = :description, status = :status WHERE id = :id";
        return $this->conn->prepare($sql)->execute([
            "name" => $category->name,
            "slug" => $category->slug,
            "description" => $category->description,
            "status" => $category->status,
            "id" => $category->id
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM categories WHERE id = :id");
        $stmt->execute(["id" => $id]);
        return $stmt->rowCount() > 0;
    }

    private function map(array $row): Category
    {
        $item = new Category($row["name"]);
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
