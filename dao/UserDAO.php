<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/User.php";

class UserDAO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    public function getAll(): array
    {
        $stmt = $this->conn->query("SELECT * FROM users ORDER BY id DESC");
        $items = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $items[] = $this->map($row);
        }
        return $items;
    }

    public function getById(int $id): ?User
    {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute(["id" => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $this->map($row) : null;
    }

    public function insert(User $user, string $password): bool
    {
        $sql = "INSERT INTO users (fullname, username, email, password_hash, phone, address, role, status)
                VALUES (:fullname, :username, :email, :password_hash, :phone, :address, :role, :status)";
        $params = $this->params($user);
        $params["password_hash"] = password_hash($password, PASSWORD_DEFAULT);
        return $this->conn->prepare($sql)->execute($params);
    }

    // Để trống $newPassword nếu không đổi mật khẩu
    public function update(User $user, ?string $newPassword = null): bool
    {
        $params = $this->params($user);
        $params["id"] = $user->id;
        $passwordSql = "";

        if ($newPassword !== null && $newPassword !== "") {
            $passwordSql = ", password_hash = :password_hash";
            $params["password_hash"] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        $sql = "UPDATE users SET fullname = :fullname, username = :username, email = :email,
                phone = :phone, address = :address, role = :role, status = :status"
                . $passwordSql . " WHERE id = :id";
        return $this->conn->prepare($sql)->execute($params);
    }

    private function params(User $user): array
    {
        return [
            "fullname" => $user->fullname,
            "username" => $user->username,
            "email" => $user->email,
            "phone" => $user->phone,
            "address" => $user->address,
            "role" => $user->role,
            "status" => $user->status
        ];
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = :id");
        $stmt->execute(["id" => $id]);
        return $stmt->rowCount() > 0;
    }

    private function map(array $row): User
    {
        $item = new User($row["fullname"], $row["username"], $row["email"]);
        $item->id = (int)$row["id"];
        $item->passwordHash = $row["password_hash"];
        $item->phone = $row["phone"];
        $item->address = $row["address"];
        $item->avatar = $row["avatar"];
        $item->role = $row["role"];
        $item->status = (int)$row["status"];
        $item->createdAt = $row["created_at"];
        $item->updatedAt = $row["updated_at"];
        return $item;
    }
}
