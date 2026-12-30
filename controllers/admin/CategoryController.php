<?php
require_once PROJECT_ROOT . "/dao/CategoryDAO.php";

class CategoryController
{
    public function index(): void
    {
        $categories = [];
        $error = "";

        try {
            $categoryDAO = new CategoryDAO();
            $categories = $categoryDAO->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu danh mục.";
        }

        $this->render("index", "Quản lý danh mục", compact("categories", "error"));
    }

    public function create(): void
    {
        $category = new Category("");
        $this->render("create", "Thêm danh mục", ["category" => $category, "error" => ""]);
    }

    public function store(): void
    {
        if (!$this->isPost()) {
            return;
        }

        $category = $this->readForm();
        $error = $this->validate($category);

        if ($error === "") {
            try {
                $categoryDAO = new CategoryDAO();
                if ($categoryDAO->insert($category)) {
                    $this->redirect("created");
                }
                $error = "Thêm danh mục không thành công.";
            } catch (PDOException $e) {
                $error = $this->dbError($e, "Không thể thêm danh mục.");
            }
        }

        $this->render("create", "Thêm danh mục", compact("category", "error"));
    }

    public function edit(): void
    {
        $id = (int)($_GET["id"] ?? 0);

        try {
            $categoryDAO = new CategoryDAO();
            $category = $categoryDAO->getById($id);
        } catch (PDOException $e) {
            $this->redirect("load_failed");
        }

        if ($category === null) {
            $this->redirect("not_found");
        }

        $this->render("edit", "Cập nhật danh mục", ["category" => $category, "error" => ""]);
    }

    public function update(): void
    {
        if (!$this->isPost()) {
            return;
        }

        $category = $this->readForm();
        $category->id = (int)($_POST["id"] ?? 0);
        $error = $this->validate($category);

        try {
            $categoryDAO = new CategoryDAO();
            if ($categoryDAO->getById($category->id) === null) {
                $this->redirect("not_found");
            }
            if ($error === "") {
                if ($categoryDAO->update($category)) {
                    $this->redirect("updated");
                }
                $error = "Cập nhật danh mục không thành công.";
            }
        } catch (PDOException $e) {
            $error = $this->dbError($e, "Không thể cập nhật danh mục.");
        }

        $this->render("edit", "Cập nhật danh mục", compact("category", "error"));
    }

    public function delete(): void
    {
        if (!$this->isPost()) {
            return;
        }

        $id = (int)($_POST["id"] ?? 0);

        try {
            $categoryDAO = new CategoryDAO();
            $mess = $categoryDAO->delete($id) ? "deleted" : "delete_failed";
        } catch (PDOException $e) {
            // 1451: danh mục đang được sản phẩm tham chiếu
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

    private function readForm(): Category
    {
        $category = new Category(trim($_POST["name"] ?? ""));
        $slug = trim($_POST["slug"] ?? "");
        $category->slug = $slug !== "" ? $slug : null;
        $category->description = trim($_POST["description"] ?? "");
        $category->status = (int)($_POST["status"] ?? 1);
        return $category;
    }

    private function validate(Category $category): string
    {
        if ($category->name === "") {
            return "Tên danh mục không được để trống.";
        }
        if (mb_strlen($category->name) > 100 || mb_strlen($category->slug ?? "") > 150) {
            return "Tên danh mục hoặc Slug vượt quá độ dài cho phép.";
        }
        if (!in_array($category->status, [0, 1], true)) {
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
        header("Location: " . BASE_URL . "/admin/index.php?page=category&mess=" . $mess);
        exit;
    }

    private function render(string $view, string $title, array $data): void
    {
        extract($data);
        ob_start();
        require PROJECT_ROOT . "/views/admin/category/" . $view . ".php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }
}
