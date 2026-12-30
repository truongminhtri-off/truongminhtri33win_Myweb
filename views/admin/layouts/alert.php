<?php
$messages = ["saved" => "Lưu thành công.", "deleted" => "Xóa thành công.",
    "delete_failed" => "Không thể xóa (có thể đang chứa sản phẩm).", "not_found" => "Không tìm thấy dữ liệu."];
$mess = $_GET["mess"] ?? "";
?>
<?php if (isset($messages[$mess])): ?>
    <div class="alert alert-<?= in_array($mess, ["saved", "deleted"]) ? "success" : "danger" ?>"><?= $messages[$mess] ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
