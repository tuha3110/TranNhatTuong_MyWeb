<?php
require_once PROJECT_ROOT . "/dao/UserDAO.php";

class UserController
{
    private const ROLES = ["admin", "staff", "customer"];

    public function index(): void
    {
        $users = [];
        $error = "";

        try {
            $userDAO = new UserDAO();
            $users = $userDAO->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu người dùng.";
        }

        $this->render("index", "Quản lý người dùng", compact("users", "error"));
    }

    public function create(): void
    {
        $user = new User("", "", "");
        $this->render("create", "Thêm người dùng", ["user" => $user, "error" => ""]);
    }

    public function store(): void
    {
        if (!$this->isPost()) {
            return;
        }

        $user = $this->readForm();
        $password = $_POST["password"] ?? "";
        $error = $this->validate($user, $password, true);

        if ($error === "") {
            try {
                $userDAO = new UserDAO();
                if ($userDAO->insert($user, $password)) {
                    $this->redirect("created");
                }
                $error = "Thêm người dùng không thành công.";
            } catch (PDOException $e) {
                $error = $this->dbError($e, "Không thể thêm người dùng.");
            }
        }

        $this->render("create", "Thêm người dùng", compact("user", "error"));
    }

    public function edit(): void
    {
        try {
            $userDAO = new UserDAO();
            $user = $userDAO->getById((int)($_GET["id"] ?? 0));
        } catch (PDOException $e) {
            $this->redirect("load_failed");
        }

        if ($user === null) {
            $this->redirect("not_found");
        }

        $this->render("edit", "Cập nhật người dùng", ["user" => $user, "error" => ""]);
    }

    public function update(): void
    {
        if (!$this->isPost()) {
            return;
        }

        $user = $this->readForm();
        $user->id = (int)($_POST["id"] ?? 0);
        $password = $_POST["password"] ?? "";
        $error = $this->validate($user, $password, false);

        try {
            $userDAO = new UserDAO();
            if ($userDAO->getById($user->id) === null) {
                $this->redirect("not_found");
            }
            if ($error === "") {
                if ($userDAO->update($user, $password)) {
                    $this->redirect("updated");
                }
                $error = "Cập nhật người dùng không thành công.";
            }
        } catch (PDOException $e) {
            $error = $this->dbError($e, "Không thể cập nhật người dùng.");
        }

        $this->render("edit", "Cập nhật người dùng", compact("user", "error"));
    }

    public function delete(): void
    {
        if (!$this->isPost()) {
            return;
        }

        try {
            $userDAO = new UserDAO();
            $mess = $userDAO->delete((int)($_POST["id"] ?? 0)) ? "deleted" : "delete_failed";
        } catch (PDOException $e) {
            $mess = "delete_failed";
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

    private function readForm(): User
    {
        $user = new User(
            trim($_POST["fullname"] ?? ""),
            trim($_POST["username"] ?? ""),
            trim($_POST["email"] ?? "")
        );
        $user->phone = trim($_POST["phone"] ?? "");
        $user->address = trim($_POST["address"] ?? "");
        $user->role = $_POST["role"] ?? "customer";
        $user->status = (int)($_POST["status"] ?? 1);
        return $user;
    }

    private function validate(User $user, string $password, bool $isNew): string
    {
        if ($user->fullname === "" || mb_strlen($user->fullname) > 100) {
            return "Họ tên không được để trống và tối đa 100 ký tự.";
        }
        if (!preg_match('/^[A-Za-z0-9_.]{3,50}$/', $user->username)) {
            return "Tên đăng nhập gồm 3-50 ký tự: chữ không dấu, số, dấu chấm hoặc gạch dưới.";
        }
        if (!filter_var($user->email, FILTER_VALIDATE_EMAIL) || mb_strlen($user->email) > 150) {
            return "Email không hợp lệ.";
        }
        if (($isNew || $password !== "") && strlen($password) < 6) {
            return "Mật khẩu phải có ít nhất 6 ký tự.";
        }
        if ($user->phone !== "" && !preg_match('/^[0-9+ ]{8,20}$/', $user->phone)) {
            return "Số điện thoại không hợp lệ.";
        }
        if (mb_strlen($user->address) > 255) {
            return "Địa chỉ tối đa 255 ký tự.";
        }
        if (!in_array($user->role, self::ROLES, true) || !in_array($user->status, [0, 1], true)) {
            return "Vai trò hoặc trạng thái không hợp lệ.";
        }
        return "";
    }

    private function dbError(PDOException $e, string $default): string
    {
        return ($e->errorInfo[1] ?? 0) === 1062 ? "Tên đăng nhập hoặc Email đã tồn tại." : $default;
    }

    private function redirect(string $mess): void
    {
        header("Location: " . BASE_URL . "/admin/index.php?page=user&mess=" . $mess);
        exit;
    }

    private function render(string $view, string $title, array $data): void
    {
        extract($data);
        ob_start();
        require PROJECT_ROOT . "/views/admin/user/" . $view . ".php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }
}
