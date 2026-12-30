<?php
require_once PROJECT_ROOT . "/dao/UserDAO.php";
class UserController extends BaseController
{
    public function index(): void
    {
        $users = []; $error = "";
        try { $users = (new UserDAO())->getAll(); }
        catch (PDOException $e) { $error = "Không thể tải dữ liệu người dùng."; }
        $this->render("user/index", "Quản lý người dùng", compact("users", "error"));
    }

    public function create(): void { $this->form("create", new User()); }

    public function edit(): void { $this->form("edit", $this->find((int)($_GET["id"] ?? 0))); }

    public function store(): void { $this->save("create"); }

    public function update(): void { $this->save("edit"); }

    public function delete(): void
    {
        $this->requirePost();
        try { $ok = (new UserDAO())->delete((int)($_POST["id"] ?? 0)); }
        catch (PDOException $e) { $ok = false; }
        $this->redirect("user", $ok ? "deleted" : "delete_failed");
    }

    private function find(int $id): User
    {
        try { $item = (new UserDAO())->getById($id); }
        catch (PDOException $e) { $item = null; }
        if (!$item) $this->redirect("user", "not_found");
        return $item;
    }

    private function form(string $view, User $item, string $error = ""): void
    {
        $this->render("user/$view", $view === "create" ? "Thêm người dùng" : "Sửa người dùng", compact("item", "error"));
    }

    private function save(string $view): void
    {
        $this->requirePost();
        $item = $view === "edit" ? $this->find((int)($_POST["id"] ?? 0)) : new User();
        $error = "";
        foreach (["fullname", "username", "email", "phone", "address", "role"] as $k) $item->$k = trim($_POST[$k] ?? "");
        $item->status = (int)($_POST["status"] ?? 1);
        $password = $_POST["password"] ?? "";
        if ($item->fullname === "" || $item->username === "") $error = "Họ tên và tên đăng nhập không được để trống.";
        elseif (mb_strlen($item->fullname) > 100 || mb_strlen($item->username) > 50 || mb_strlen($item->phone) > 20
            || mb_strlen($item->address) > 255 || mb_strlen($item->email) > 150) $error = "Dữ liệu vượt quá độ dài cho phép.";
        elseif (!filter_var($item->email, FILTER_VALIDATE_EMAIL)) $error = "Email không hợp lệ.";
        elseif (!in_array($item->role, ["admin", "staff", "customer"], true) || !in_array($item->status, [0, 1], true)) $error = "Vai trò hoặc trạng thái không hợp lệ.";
        elseif (($view === "create" || $password !== "") && strlen($password) < 6) $error = "Mật khẩu phải từ 6 ký tự.";
        elseif ($password !== "") $item->passwordHash = password_hash($password, PASSWORD_DEFAULT);
        if ($error === "") {
            try {
                $dao = new UserDAO();
                $ok = $view === "edit" ? $dao->update($item) : $dao->insert($item);
                if ($ok) $this->redirect("user", "saved");
                $error = "Lưu không thành công.";
            } catch (PDOException $e) {
                $error = "Không thể lưu. Kiểm tra dữ liệu có bị trùng không.";
            }
        }
        $this->form($view, $item, $error);
    }
}
