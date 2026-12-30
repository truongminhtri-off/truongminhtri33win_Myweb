<?php
require_once PROJECT_ROOT . "/dao/BrandDAO.php";
class BrandController extends BaseController
{
    public function index(): void
    {
        $brands = []; $error = "";
        try { $brands = (new BrandDAO())->getAll(); }
        catch (PDOException $e) { $error = "Không thể tải dữ liệu thương hiệu."; }
        $this->render("brand/index", "Quản lý thương hiệu", compact("brands", "error"));
    }

    public function create(): void { $this->form("create", new Brand("")); }

    public function edit(): void { $this->form("edit", $this->find((int)($_GET["id"] ?? 0))); }

    public function store(): void { $this->save("create"); }

    public function update(): void { $this->save("edit"); }

    public function delete(): void
    {
        $this->requirePost();
        try { $ok = (new BrandDAO())->delete((int)($_POST["id"] ?? 0)); }
        catch (PDOException $e) { $ok = false; }
        $this->redirect("brand", $ok ? "deleted" : "delete_failed");
    }

    private function find(int $id): Brand
    {
        try { $item = (new BrandDAO())->getById($id); }
        catch (PDOException $e) { $item = null; }
        if (!$item) $this->redirect("brand", "not_found");
        return $item;
    }

    private function form(string $view, Brand $item, string $error = ""): void
    {
        $this->render("brand/$view", $view === "create" ? "Thêm thương hiệu" : "Sửa thương hiệu", compact("item", "error"));
    }

    private function save(string $view): void
    {
        $this->requirePost();
        $item = $view === "edit" ? $this->find((int)($_POST["id"] ?? 0)) : new Brand("");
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
                $dao = new BrandDAO();
                $ok = $view === "edit" ? $dao->update($item) : $dao->insert($item);
                if ($ok) $this->redirect("brand", "saved");
                $error = "Lưu không thành công.";
            } catch (PDOException $e) {
                $error = "Không thể lưu. Kiểm tra dữ liệu có bị trùng không.";
            }
        }
        $this->form($view, $item, $error);
    }
}
