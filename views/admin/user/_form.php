<?php require __DIR__ . "/../layouts/alert.php"; ?>
<form method="POST" action="index.php?page=user&action=<?= $action ?>">
<input type="hidden" name="id" value="<?= $item->id ?>">
<label class="form-label">Họ tên</label>
<input type="text" name="fullname" class="form-control mb-3" value="<?= htmlspecialchars($item->fullname ?? "") ?>" required>
<label class="form-label">Tên đăng nhập</label>
<input type="text" name="username" class="form-control mb-3" value="<?= htmlspecialchars($item->username ?? "") ?>" required>
<label class="form-label">Email</label>
<input type="email" name="email" class="form-control mb-3" value="<?= htmlspecialchars($item->email ?? "") ?>" required>
<label class="form-label">Mật khẩu (khi sửa: để trống nếu không đổi)</label>
<input type="password" name="password" class="form-control mb-3" >
<label class="form-label">Điện thoại</label>
<input type="text" name="phone" class="form-control mb-3" value="<?= htmlspecialchars($item->phone ?? "") ?>" >
<label class="form-label">Địa chỉ</label>
<input type="text" name="address" class="form-control mb-3" value="<?= htmlspecialchars($item->address ?? "") ?>" >
<label class="form-label">Vai trò</label>
<select name="role" class="form-select mb-3">
    <?php foreach (["customer", "staff", "admin"] as $role): ?>
    <option <?= $item->role === $role ? "selected" : "" ?>><?= $role ?></option>
    <?php endforeach; ?>
</select>
<label class="form-label">Trạng thái</label>
<select name="status" class="form-select mb-3">
    <option value="1">Hoạt động</option>
    <option value="0" <?= $item->status === 0 ? "selected" : "" ?>>Ngừng / Khóa</option>
</select>
<button type="submit" class="btn btn-primary">Lưu dữ liệu</button>
<a href="index.php?page=user" class="btn btn-secondary">Quay lại</a>
</form>
