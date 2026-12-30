<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Cập nhật sản phẩm</h4>
    <a href="index.php?page=product" class="btn btn-secondary btn-sm">Quay lại danh sách</a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" action="index.php?page=product&action=update" enctype="multipart/form-data" class="card card-body">
    <input type="hidden" name="id" value="<?= $product->id ?>">
    <div class="row">
        <div class="col-md-12 mb-3">
            <label class="form-label">Tên sản phẩm *</label>
            <input type="text" name="name" class="form-control" maxlength="200" value="<?= htmlspecialchars($product->name) ?>" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Mã SKU</label>
            <input type="text" name="sku" class="form-control" maxlength="50" value="<?= htmlspecialchars($product->sku ?? "") ?>">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Slug</label>
            <input type="text" name="slug" class="form-control" maxlength="250" value="<?= htmlspecialchars($product->slug ?? "") ?>">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Danh mục *</label>
            <select name="category_id" class="form-select" required>
                <option value="">-- Chọn danh mục --</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= $category->id ?>" <?= $category->id == $product->categoryId ? "selected" : "" ?>><?= htmlspecialchars($category->name) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Thương hiệu</label>
            <select name="brand_id" class="form-select">
                <option value="">-- Chọn thương hiệu --</option>
                <?php foreach ($brands as $brand): ?>
                    <option value="<?= $brand->id ?>" <?= $brand->id == $product->brandId ? "selected" : "" ?>><?= htmlspecialchars($brand->name) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Giá bán *</label>
            <input type="number" name="price" class="form-control" min="0" step="1000" value="<?= htmlspecialchars($product->price) ?>" required>
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Giá khuyến mãi</label>
            <input type="number" name="sale_price" class="form-control" min="0" step="1000" value="<?= htmlspecialchars($product->salePrice ?? "") ?>">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Số lượng tồn kho *</label>
            <input type="number" name="quantity" class="form-control" min="0" step="1" value="<?= htmlspecialchars($product->quantity) ?>" required>
        </div>
        <div class="col-md-12 mb-3">
            <label class="form-label">Hình ảnh hiện tại</label>
            <div class="mb-2">
                <?php if (!empty($product->image)): ?>
                    <img id="preview" src="<?= BASE_URL ?>/uploads/products/<?= rawurlencode($product->image) ?>" width="150" class="img-thumbnail" alt="Ảnh hiện tại">
                <?php else: ?>
                    <img id="preview" src="<?= BASE_URL ?>/assets/images/default-product.jpg" width="150" class="img-thumbnail" alt="Ảnh mặc định">
                <?php endif; ?>
            </div>
            <input type="file" name="image" id="image" class="form-control" accept="image/jpeg,image/png,image/webp">
            <small class="text-muted">Không chọn ảnh mới nếu muốn giữ nguyên ảnh hiện tại. (Tối đa 200KB)</small>
        </div>
        <div class="col-md-12 mb-3">
            <label class="form-label">Mô tả sản phẩm</label>
            <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($product->description ?? "") ?></textarea>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Trạng thái</label>
            <select name="status" class="form-select">
                <option value="1" <?= $product->status == 1 ? "selected" : "" ?>>Hoạt động</option>
                <option value="0" <?= $product->status == 0 ? "selected" : "" ?>>Ngừng hoạt động</option>
            </select>
        </div>
        <div class="col-md-6 mb-3 d-flex align-items-end">
            <div class="form-check">
                <input type="checkbox" name="is_featured" id="is_featured" value="1" class="form-check-input" <?= $product->isFeatured == 1 ? "checked" : "" ?>>
                <label for="is_featured" class="form-check-label">Sản phẩm nổi bật</label>
            </div>
        </div>
    </div>
    <div>
        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="index.php?page=product" class="btn btn-secondary">Quay lại</a>
    </div>
</form>

<script src="<?= BASE_URL ?>/assets/js/image-preview.js"></script>
