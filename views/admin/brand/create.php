<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Thêm sản phẩm</h4>
    <a href="index.php?page=product" class="btn btn-secondary btn-sm">Quay lại danh sách</a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" action="index.php?page=product&action=store" enctype="multipart/form-data" class="card card-body">
    <div class="row">
        <div class="col-md-12 mb-3">
            <label class="form-label">Tên sản phẩm *</label>
            <input type="text" name="name" class="form-control" maxlength="200" value="<?= htmlspecialchars($name ?? "") ?>" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Mã SKU</label>
            <input type="text" name="sku" class="form-control" maxlength="50" value="<?= htmlspecialchars($sku ?? "") ?>">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Slug</label>
            <input type="text" name="slug" class="form-control" maxlength="250" value="<?= htmlspecialchars($slug ?? "") ?>">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Danh mục *</label>
            <select name="category_id" class="form-select" required>
                <option value="">-- Chọn danh mục --</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= $category->id ?>" <?= ($categoryId ?? "") == $category->id ? "selected" : "" ?>><?= htmlspecialchars($category->name) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Thương hiệu</label>
            <select name="brand_id" class="form-select">
                <option value="">-- Chọn thương hiệu --</option>
                <?php foreach ($brands as $brand): ?>
                    <option value="<?= $brand->id ?>" <?= ($brandId ?? "") == $brand->id ? "selected" : "" ?>><?= htmlspecialchars($brand->name) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Giá bán *</label>
            <input type="number" name="price" class="form-control" min="0" step="1000" value="<?= htmlspecialchars($price ?? "0") ?>" required>
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Giá khuyến mãi</label>
            <input type="number" name="sale_price" class="form-control" min="0" step="1000" value="<?= htmlspecialchars($salePrice ?? "") ?>">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Số lượng tồn kho *</label>
            <input type="number" name="quantity" class="form-control" min="0" step="1" value="<?= htmlspecialchars($quantity ?? "0") ?>" required>
        </div>
        <div class="col-md-12 mb-3">
            <label class="form-label">Hình ảnh sản phẩm</label>
            <div class="mb-2">
                <img id="preview" src="<?= BASE_URL ?>/assets/images/default-product.jpg" width="150" class="img-thumbnail" alt="Xem trước">
            </div>
            <input type="file" name="image" id="image" class="form-control" accept="image/jpeg,image/png,image/webp">
            <small class="text-muted">Định dạng JPG, PNG, WEBP. Tối đa 200KB.</small>
        </div>
        <div class="col-md-12 mb-3">
            <label class="form-label">Mô tả sản phẩm</label>
            <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($description ?? "") ?></textarea>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Trạng thái</label>
            <select name="status" class="form-select">
                <option value="1" <?= ($status ?? "1") == "1" ? "selected" : "" ?>>Hoạt động</option>
                <option value="0" <?= ($status ?? "1") == "0" ? "selected" : "" ?>>Ngừng hoạt động</option>
            </select>
        </div>
        <div class="col-md-6 mb-3 d-flex align-items-end">
            <div class="form-check">
                <input type="checkbox" name="is_featured" id="is_featured" value="1" class="form-check-input" <?= ($isFeatured ?? 0) == 1 ? "checked" : "" ?>>
                <label for="is_featured" class="form-check-label">Sản phẩm nổi bật</label>
            </div>
        </div>
    </div>
    <div>
        <button type="submit" class="btn btn-primary">Lưu dữ liệu</button>
        <a href="index.php?page=product" class="btn btn-secondary">Quay lại</a>
    </div>
</form>

<script src="<?= BASE_URL ?>/assets/js/image-preview.js"></script>
