<?php
class BaseController
{
    protected function render(string $view, string $title, array $data = []): void
    {
        extract($data);
        ob_start();
        require PROJECT_ROOT . "/views/admin/" . $view . ".php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    protected function requirePost(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            exit("Phương thức không được hỗ trợ.");
        }
    }

    protected function redirect(string $page, string $mess): void
    {
        header("Location: " . BASE_URL . "/admin/index.php?page=$page&mess=$mess");
        exit;
    }
}