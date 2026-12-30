<div class="d-flex justify-content-between mb-3">
    <h2>Quản lý danh mục</h2>
    <a href="index.php?page=category&action=create" class="btn btn-primary">Thêm mới</a>
</div>
<?php require __DIR__ . "/../layouts/alert.php"; ?>
<table class="table table-bordered table-hover">
    <tr><th>ID</th><th>Tên</th><th>Slug</th><th>Trạng thái</th><th>Thao tác</th></tr>
    <?php foreach ($categories as $item): ?>
    <tr>
        <td><?= $item->id ?></td>
        <td><?= htmlspecialchars($item->name ?? "") ?></td><td><?= htmlspecialchars($item->slug ?? "") ?></td>
        <td><?= $item->status == 1 ? "Hoạt động" : "Ngừng / Khóa" ?></td>
        <td>
            <a href="index.php?page=category&action=edit&id=<?= $item->id ?>" class="btn btn-warning btn-sm">Sửa</a>
            <form method="POST" action="index.php?page=category&action=delete" class="d-inline" onsubmit="return confirm('Bạn có muốn xóa?')">
                <input type="hidden" name="id" value="<?= $item->id ?>">
                <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
