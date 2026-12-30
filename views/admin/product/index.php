<h2>Quản lý sản phẩm</h2>
<?php require __DIR__ . "/../layouts/alert.php"; ?>
<table class="table table-bordered">
    <tr><th>ID</th><th>Tên</th><th>Giá</th><th>Số lượng</th></tr>
    <?php foreach ($products as $p): ?>
    <tr><td><?= $p->id ?></td><td><?= htmlspecialchars($p->name) ?></td><td><?= number_format($p->price) ?> đ</td><td><?= $p->quantity ?></td></tr>
    <?php endforeach; ?>
</table>
