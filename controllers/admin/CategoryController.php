<?php
require_once PROJECT_ROOT . "/dao/CategoryDAO.php";
class CategoryController extends BaseController
{
    public function index(): void
    {
        $categories = []; $error = "";
        try { $categories = (new CategoryDAO())->getAll(); }
        catch (PDOException $e) { $error = "Không thể tải dữ liệu danh mục."; }
        $this->render("category/index", "Quản lý danh mục", compact("categories", "error"));
    }

    public function create(): void { $this->form("create", new Category("")); }

    public function edit(): void { $this->form("edit", $this->find((int)($_GET["id"] ?? 0))); }

    public function store(): void { $this->save("create"); }

    public function update(): void { $this->save("edit"); }

    public function delete(): void
    {
        $this->requirePost();
        try { $ok = (new CategoryDAO())->delete((int)($_POST["id"] ?? 0)); }
        catch (PDOException $e) { $ok = false; }
        $this->redirect("category", $ok ? "deleted" : "delete_failed");
    }

    private function find(int $id): Category
    {
        try { $item = (new CategoryDAO())->getById($id); }
        catch (PDOException $e) { $item = null; }
        if (!$item) $this->redirect("category", "not_found");
        return $item;
    }

    private function form(string $view, Category $item, string $error = ""): void
    {
        $this->render("category/$view", $view === "create" ? "Thêm danh mục" : "Sửa danh mục", compact("item", "error"));
    }

    private function save(string $view): void
    {
        $this->requirePost();
        $item = $view === "edit" ? $this->find((int)($_POST["id"] ?? 0)) : new Category("");
        $error = "";
        $item->name = trim($_POST["name"] ?? "");
        $item->slug = trim($_POST["slug"] ?? "") ?: null;
        $item->description = trim($_POST["description"] ?? "");
        $item->status = (int)($_POST["status"] ?? 1);
        if ($item->name === "") $error = "Tên không được để trống.";
        elseif (mb_strlen($item->name) > 100 || mb_strlen($item->slug ?? "") > 150) $error = "Tên hoặc slug quá dài.";
        elseif (!in_array($item->status, [0, 1], true)) $error = "Trạng thái không hợp lệ.";
        if ($error === "") {
            try {
                $dao = new CategoryDAO();
                $ok = $view === "edit" ? $dao->update($item) : $dao->insert($item);
                if ($ok) $this->redirect("category", "saved");
                $error = "Lưu không thành công.";
            } catch (PDOException $e) {
                $error = "Không thể lưu. Kiểm tra dữ liệu có bị trùng không.";
            }
        }
        $this->form($view, $item, $error);
    }
}
