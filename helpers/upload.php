<?php
function uploadImage(array $file, string $folder): ?string
{
    if (!isset($file["error"]) || $file["error"] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file["error"] !== UPLOAD_ERR_OK) {
        throw new RuntimeException("Upload thất bại.");
    }
    if ($file["size"] > 200 * 1024) {
        throw new RuntimeException("Hình ảnh không được vượt quá 200KB.");
    }

    $allowedTypes = [
        "image/jpeg" => "jpg",
        "image/png"  => "png",
        "image/webp" => "webp"
    ];

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file["tmp_name"]);
    if (!isset($allowedTypes[$mime])) {
        throw new RuntimeException("Định dạng hình ảnh không hợp lệ (Chỉ nhận JPG, PNG, WEBP).");
    }

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $extension = $allowedTypes[$mime];
    $fileName = bin2hex(random_bytes(16)) . "." . $extension;
    $destination = rtrim($folder, "/\\") . "/" . $fileName;

    if (!move_uploaded_file($file["tmp_name"], $destination)) {
        throw new RuntimeException("Không thể lưu hình ảnh.");
    }

    return $fileName;
}

function deleteImage(?string $fileName, string $folder): bool
{
    if (empty($fileName)) {
        return false;
    }
    if (!preg_match('/^[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp)$/i', $fileName)) {
        return false;
    }
    $filePath = rtrim($folder, "/\\") . "/" . $fileName;
    if (is_file($filePath)) {
        return unlink($filePath);
    }
    return false;
}
