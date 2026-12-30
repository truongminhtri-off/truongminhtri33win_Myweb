<?php
class ProductController
{
    private function validateProduct(array $data, ProductDAO $productDAO, int $excludeId = 0): string
    {
        $name = trim($data["name"] ?? "");
        $sku = trim($data["sku"] ?? "");
        $slug = trim($data["slug"] ?? "");
        $categoryId = (int)($data["category_id"] ?? 0);
        $price = $data["price"] ?? "";
        $salePrice = $data["sale_price"] ?? "";
        $quantity = $data["quantity"] ?? "";
        $status = $data["status"] ?? "1";

        if ($name === "") return "Tên sản phẩm không được để trống.";
        if (mb_strlen($name) > 200) return "Tên sản phẩm không vượt quá 200 ký tự.";
        if (mb_strlen($sku) > 50) return "Mã SKU tối đa 50 ký tự.";
        if ($sku !== "" && $productDAO->isDuplicate("sku", $sku, $excludeId)) return "Mã SKU đã tồn tại.";
        if (mb_strlen($slug) > 250) return "Slug tối đa 250 ký tự.";
        if ($slug !== "" && $productDAO->isDuplicate("slug", $slug, $excludeId)) return "Slug đã tồn tại.";
        if ($categoryId <= 0) return "Vui lòng chọn danh mục hợp lệ.";
        if (!is_numeric($price) || $price < 0) return "Giá bán không hợp lệ.";
        if ($salePrice !== "" && (!is_numeric($salePrice) || $salePrice < 0 || $salePrice >= $price)) {
            return "Giá khuyến mãi phải nhỏ hơn giá bán và không âm.";
        }
        if ($quantity === "" || filter_var($quantity, FILTER_VALIDATE_INT) === false || (int)$quantity < 0) {
            return "Số lượng tồn kho phải là số nguyên không âm.";
        }
        if (!in_array((string)$status, ["0", "1"], true)) return "Trạng thái không hợp lệ.";

        return "";
    }

    public function index(): void
    {
        $title = "Quản lý sản phẩm";
        $error = "";
        $products = [];
        $categories = [];
        $brands = [];
        $totalRecords = 0;
        $totalPages = 0;
        $offset = 0;

        $keyword = trim($_GET["keyword"] ?? "");
        $categoryId = (int)($_GET["category_id"] ?? 0);
        $brandId = (int)($_GET["brand_id"] ?? 0);
        $status = $_GET["status"] ?? "";
        $sort = $_GET["sort"] ?? "newest";

        $currentPage = max(1, (int)($_GET["p"] ?? 1));
        $pageSize = 10;

        try {
            $categories = (new CategoryDAO())->getAll();
            $brands = (new BrandDAO())->getAll();
            $productDAO = new ProductDAO();

            $totalRecords = $productDAO->countProducts($keyword, $categoryId, $brandId, $status);
            $totalPages = (int)ceil($totalRecords / $pageSize);
            $currentPage = min($currentPage, max(1, $totalPages));
            $offset = ($currentPage - 1) * $pageSize;

            $products = $productDAO->search($keyword, $categoryId, $brandId, $status, $sort, $pageSize, $offset);
        } catch (PDOException $e) {
            $error = "Không thể tải danh sách sản phẩm.";
        }

        ob_start();
        require PROJECT_ROOT . "/views/admin/product/index.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function create(): void
    {
        $title = "Thêm sản phẩm";
        $categories = [];
        $brands = [];
        $error = "";
        try {
            $categories = (new CategoryDAO())->getAll();
            $brands = (new BrandDAO())->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu.";
        }

        ob_start();
        require PROJECT_ROOT . "/views/admin/product/create.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function store(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            return;
        }

        $title = "Thêm sản phẩm";
        $name = trim($_POST["name"] ?? "");
        $sku = trim($_POST["sku"] ?? "");
        $slug = trim($_POST["slug"] ?? "");
        $categoryId = $_POST["category_id"] ?? "";
        $brandId = $_POST["brand_id"] ?? "";
        $price = $_POST["price"] ?? "";
        $salePrice = $_POST["sale_price"] ?? "";
        $quantity = $_POST["quantity"] ?? "0";
        $description = trim($_POST["description"] ?? "");
        $isFeatured = isset($_POST["is_featured"]) ? 1 : 0;
        $status = $_POST["status"] ?? "1";

        $productDAO = new ProductDAO();
        $error = $this->validateProduct($_POST, $productDAO);
        $fileName = null;

        if ($error === "") {
            try {
                if (isset($_FILES["image"])) {
                    $fileName = uploadImage($_FILES["image"], PROJECT_ROOT . "/uploads/products");
                }

                $product = new Product($name);
                $product->sku = $sku !== "" ? $sku : null;
                $product->slug = $slug !== "" ? $slug : null;
                $product->categoryId = (int)$categoryId;
                $product->brandId = $brandId !== "" ? (int)$brandId : null;
                $product->price = (float)$price;
                $product->salePrice = $salePrice !== "" ? (float)$salePrice : null;
                $product->quantity = (int)$quantity;
                $product->description = $description;
                $product->isFeatured = $isFeatured;
                $product->status = (int)$status;
                $product->image = $fileName;

                if ($productDAO->insert($product)) {
                    header("Location: index.php?page=product&mess=created");
                    exit;
                }
                $error = "Thêm sản phẩm không thành công.";
            } catch (PDOException $e) {
                $error = "Không thể lưu sản phẩm vào CSDL.";
            } catch (RuntimeException $e) {
                $error = $e->getMessage();
            }

            if ($error !== "" && $fileName !== null) {
                deleteImage($fileName, PROJECT_ROOT . "/uploads/products");
            }
        }

        $categories = (new CategoryDAO())->getAll();
        $brands = (new BrandDAO())->getAll();

        ob_start();
        require PROJECT_ROOT . "/views/admin/product/create.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function edit(): void
    {
        $title = "Cập nhật sản phẩm";
        $error = "";
        $id = (int)($_GET["id"] ?? 0);
        if ($id <= 0) {
            header("Location: index.php?page=product");
            exit;
        }

        try {
            $productDAO = new ProductDAO();
            $product = $productDAO->getById($id);
            if ($product === null) {
                header("Location: index.php?page=product&mess=not_found");
                exit;
            }
            $categories = (new CategoryDAO())->getAll();
            $brands = (new BrandDAO())->getAll();
        } catch (PDOException $e) {
            header("Location: index.php?page=product&mess=load_failed");
            exit;
        }

        ob_start();
        require PROJECT_ROOT . "/views/admin/product/edit.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function update(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            return;
        }

        $title = "Cập nhật sản phẩm";
        $id = (int)($_POST["id"] ?? 0);
        $productDAO = new ProductDAO();
        $product = $productDAO->getById($id);

        if ($product === null) {
            header("Location: index.php?page=product&mess=not_found");
            exit;
        }

        $oldImage = $product->image;
        $newImage = null;
        $folder = PROJECT_ROOT . "/uploads/products";

        $product->name = trim($_POST["name"] ?? "");
        $product->sku = trim($_POST["sku"] ?? "") !== "" ? trim($_POST["sku"]) : null;
        $product->slug = trim($_POST["slug"] ?? "") !== "" ? trim($_POST["slug"]) : null;
        $product->categoryId = (int)($_POST["category_id"] ?? 0);
        $product->brandId = ($_POST["brand_id"] ?? "") !== "" ? (int)$_POST["brand_id"] : null;
        $product->price = (float)($_POST["price"] ?? 0);
        $product->salePrice = ($_POST["sale_price"] ?? "") !== "" ? (float)$_POST["sale_price"] : null;
        $product->quantity = (int)($_POST["quantity"] ?? 0);
        $product->description = trim($_POST["description"] ?? "");
        $product->isFeatured = isset($_POST["is_featured"]) ? 1 : 0;
        $product->status = (int)($_POST["status"] ?? 1);

        $error = $this->validateProduct($_POST, $productDAO, $id);

        if ($error === "") {
            try {
                if (isset($_FILES["image"])) {
                    $newImage = uploadImage($_FILES["image"], $folder);
                }
                $product->image = $newImage ?? $oldImage;

                if ($productDAO->update($product)) {
                    if ($newImage !== null && $oldImage !== $newImage) {
                        deleteImage($oldImage, $folder);
                    }
                    header("Location: index.php?page=product&mess=updated");
                    exit;
                }
                $error = "Cập nhật sản phẩm không thành công.";
            } catch (PDOException $e) {
                $error = "Không thể cập nhật dữ liệu.";
            } catch (RuntimeException $e) {
                $error = $e->getMessage();
            }

            if ($newImage !== null) {
                deleteImage($newImage, $folder);
            }
            $product->image = $oldImage;
        }

        $categories = (new CategoryDAO())->getAll();
        $brands = (new BrandDAO())->getAll();

        ob_start();
        require PROJECT_ROOT . "/views/admin/product/edit.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }
        public function delete(): void
    {

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            return;
        }

        $id = (int)($_POST["id"] ?? 0);
        try {
            $productDAO = new ProductDAO();
            $product = $productDAO->getById($id);
            if ($product === null) {
                header("Location: index.php?page=product&mess=not_found");
                exit;
            }
            if ($productDAO->delete($id)) {
                deleteImage($product->image, PROJECT_ROOT . "/uploads/products");
                header("Location: index.php?page=product&mess=deleted");
                exit;
            }
        } catch (PDOException $e) {
            header("Location: index.php?page=product&mess=delete_error");
            exit;
        }
    }
}
