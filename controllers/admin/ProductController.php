<?php
require_once PROJECT_ROOT . "/dao/ProductDAO.php";
class ProductController extends BaseController
{
    public function index(): void
    {
        $products = []; $error = "";
        try { $products = (new ProductDAO())->getAll(); }
        catch (PDOException $e) { $error = "Không thể tải dữ liệu sản phẩm."; }
        $this->render("product/index", "Quản lý sản phẩm", compact("products", "error"));
    }
}
