<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Product.php";

class ProductDAO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    public function getAll(): array
    {
        $stmt = $this->conn->query("SELECT * FROM products ORDER BY id DESC");
        $items = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $items[] = $this->map($row);
        }
        return $items;
    }

    private function map(array $row): Product
    {
        $item = new Product((int)$row["category_id"], $row["name"]);
        $item->id = (int)$row["id"];
        $item->brandId = $row["brand_id"] !== null ? (int)$row["brand_id"] : null;
        $item->sku = $row["sku"];
        $item->slug = $row["slug"];
        $item->price = (float)$row["price"];
        $item->salePrice = $row["sale_price"] !== null ? (float)$row["sale_price"] : null;
        $item->quantity = (int)$row["quantity"];
        $item->image = $row["image"];
        $item->description = $row["description"];
        $item->isFeatured = (int)$row["is_featured"];
        $item->status = (int)$row["status"];
        $item->createdAt = $row["created_at"];
        $item->updatedAt = $row["updated_at"];
        return $item;
    }
}
