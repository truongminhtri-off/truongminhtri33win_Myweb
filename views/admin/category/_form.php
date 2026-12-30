<?php require __DIR__ . "/../layouts/alert.php"; ?>
<form method="POST" action="index.php?page=category&action=<?= $action ?>">
<input type="hidden" name="id" value="<?= $item->id ?>">
<label class="form-label">Tên</label>
<input type="text" name="name" class="form-control mb-3" value="<?= htmlspecialchars($item->name ?? "") ?>" required maxlength="100">
<label class="form-label">Slug</label>
<input type="text" name="slug" class="form-control mb-3" value="<?= htmlspecialchars($item->slug ?? "") ?>" >
<label class="form-label">Mô tả</label>
<textarea name="description" class="form-control mb-3"><?= htmlspecialchars($item->description ?? "") ?></textarea>
<label class="form-label">Trạng thái</label>
<select name="status" class="form-select mb-3">
    <option value="1">Hoạt động</option>
    <option value="0" <?= $item->status === 0 ? "selected" : "" ?>>Ngừng / Khóa</option>
</select>
<button type="submit" class="btn btn-primary">Lưu dữ liệu</button>
<a href="index.php?page=category" class="btn btn-secondary">Quay lại</a>
</form>
