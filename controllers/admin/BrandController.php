<?php
require_once PROJECT_ROOT . "/dao/BrandDAO.php";

class BrandController
{
    public function index(): void
    {
        $brands = [];
        $error = "";

        try {
            $brandDAO = new BrandDAO();
            $brands = $brandDAO->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu thương hiệu.";
        }

        $this->render("index", "Quản lý thương hiệu", compact("brands", "error"));
    }

    public function create(): void
    {
        $brand = new Brand("");
        $this->render("create", "Thêm thương hiệu", ["brand" => $brand, "error" => ""]);
    }

    public function store(): void
    {
        if (!$this->isPost()) {
            return;
        }

        $brand = $this->readForm();
        $error = $this->validate($brand);

        if ($error === "") {
            try {
                $brandDAO = new BrandDAO();
                if ($brandDAO->insert($brand)) {
                    $this->redirect("created");
                }
                $error = "Thêm thương hiệu không thành công.";
            } catch (PDOException $e) {
                $error = $this->dbError($e, "Không thể thêm thương hiệu.");
            }
        }

        $this->render("create", "Thêm thương hiệu", compact("brand", "error"));
    }

    public function edit(): void
    {
        $id = (int)($_GET["id"] ?? 0);

        try {
            $brandDAO = new BrandDAO();
            $brand = $brandDAO->getById($id);
        } catch (PDOException $e) {
            $this->redirect("load_failed");
        }

        if ($brand === null) {
            $this->redirect("not_found");
        }

        $this->render("edit", "Cập nhật thương hiệu", ["brand" => $brand, "error" => ""]);
    }

    public function update(): void
    {
        if (!$this->isPost()) {
            return;
        }

        $brand = $this->readForm();
        $brand->id = (int)($_POST["id"] ?? 0);
        $error = $this->validate($brand);

        try {
            $brandDAO = new BrandDAO();
            if ($brandDAO->getById($brand->id) === null) {
                $this->redirect("not_found");
            }
            if ($error === "") {
                if ($brandDAO->update($brand)) {
                    $this->redirect("updated");
                }
                $error = "Cập nhật thương hiệu không thành công.";
            }
        } catch (PDOException $e) {
            $error = $this->dbError($e, "Không thể cập nhật thương hiệu.");
        }

        $this->render("edit", "Cập nhật thương hiệu", compact("brand", "error"));
    }

    public function delete(): void
    {
        if (!$this->isPost()) {
            return;
        }

        $id = (int)($_POST["id"] ?? 0);

        try {
            $brandDAO = new BrandDAO();
            $mess = $brandDAO->delete($id) ? "deleted" : "delete_failed";
        } catch (PDOException $e) {
            // 1451: thương hiệu đang được sản phẩm tham chiếu
            $mess = ($e->errorInfo[1] ?? 0) === 1451 ? "in_use" : "delete_failed";
        }

        $this->redirect($mess);
    }

    private function isPost(): bool
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            return true;
        }
        http_response_code(405);
        echo "Phương thức không được hỗ trợ.";
        return false;
    }

    private function readForm(): Brand
    {
        $brand = new Brand(trim($_POST["name"] ?? ""));
        $slug = trim($_POST["slug"] ?? "");
        $brand->slug = $slug !== "" ? $slug : null;
        $brand->description = trim($_POST["description"] ?? "");
        $brand->status = (int)($_POST["status"] ?? 1);
        return $brand;
    }

    private function validate(Brand $brand): string
    {
        if ($brand->name === "") {
            return "Tên thương hiệu không được để trống.";
        }
        if (mb_strlen($brand->name) > 100 || mb_strlen($brand->slug ?? "") > 150) {
            return "Tên thương hiệu hoặc Slug vượt quá độ dài cho phép.";
        }
        if (!in_array($brand->status, [0, 1], true)) {
            return "Trạng thái không hợp lệ.";
        }
        return "";
    }

    private function dbError(PDOException $e, string $default): string
    {
        // 1062: trùng giá trị UNIQUE
        return ($e->errorInfo[1] ?? 0) === 1062 ? "Slug đã tồn tại." : $default;
    }

    private function redirect(string $mess): void
    {
        header("Location: " . BASE_URL . "/admin/index.php?page=brand&mess=" . $mess);
        exit;
    }

    private function render(string $view, string $title, array $data): void
    {
        extract($data);
        ob_start();
        require PROJECT_ROOT . "/views/admin/brand/" . $view . ".php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }
}
