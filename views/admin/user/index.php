<div class="d-flex justify-content-between mb-3">
    <h2>Quản lý người dùng</h2>
    <a href="index.php?page=user&action=create" class="btn btn-primary">Thêm mới</a>
</div>
<?php require __DIR__ . "/../layouts/alert.php"; ?>
<table class="table table-bordered table-hover">
    <tr><th>ID</th><th>Họ tên</th><th>Tên đăng nhập</th><th>Email</th><th>Vai trò</th><th>Trạng thái</th><th>Thao tác</th></tr>
    <?php foreach ($users as $item): ?>
    <tr>
        <td><?= $item->id ?></td>
        <td><?= htmlspecialchars($item->fullname ?? "") ?></td><td><?= htmlspecialchars($item->username ?? "") ?></td><td><?= htmlspecialchars($item->email ?? "") ?></td><td><?= htmlspecialchars($item->role ?? "") ?></td>
        <td><?= $item->status == 1 ? "Hoạt động" : "Ngừng / Khóa" ?></td>
        <td>
            <a href="index.php?page=user&action=edit&id=<?= $item->id ?>" class="btn btn-warning btn-sm">Sửa</a>
            <form method="POST" action="index.php?page=user&action=delete" class="d-inline" onsubmit="return confirm('Bạn có muốn xóa?')">
                <input type="hidden" name="id" value="<?= $item->id ?>">
                <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
