<?php include BASE_PATH . '/app/views/shares/header.php'; ?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="d-flex align-items-center gap-3 mb-4">
                <a href="<?= BASE_URL ?>/Product" style="width:38px;height:38px;background:#f1f5f9;border-radius:10px;display:flex;align-items:center;justify-content:center;color:#64748b;text-decoration:none;">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <div>
                    <h2 style="font-size:1.4rem;font-weight:800;color:#0f172a;margin:0;">Chỉnh sửa sản phẩm</h2>
                    <p style="color:#94a3b8;font-size:13px;margin:0;">ID: #<?= htmlspecialchars($product->id) ?> &mdash; <?= htmlspecialchars($product->name) ?></p>
                </div>
            </div>

            <?php if (!empty($errors)): ?>
            <div style="background:#fee2e2;border:1px solid #fecaca;color:#991b1b;padding:14px;border-radius:8px;margin-bottom:24px;font-size:13px;">
                <ul style="margin:0;padding-left:20px;">
                    <?php foreach ($errors as $error): ?>
                    <li style="margin:5px 0;"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm rounded-4 p-4">
                <form method="POST" action="<?= BASE_URL ?>/Product/update" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($product->id) ?>">
                    <input type="hidden" name="existing_image" value="<?= htmlspecialchars($product->image ?? '') ?>">

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold" style="color:#334155;">Tên sản phẩm <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control rounded-3" required
                                   value="<?= htmlspecialchars($product->name) ?>" style="padding:10px 14px;">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" style="color:#334155;">Mô tả sản phẩm</label>
                            <textarea name="description" class="form-control rounded-3" rows="4"
                                      style="padding:10px 14px;"><?= htmlspecialchars($product->description ?? '') ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color:#334155;">Giá bán (VNĐ) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text rounded-start-3">₫</span>
                                <input type="number" name="price" class="form-control rounded-end-3"
                                       step="1000" min="0" required value="<?= htmlspecialchars($product->price) ?>"
                                       style="padding:10px 14px;">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color:#334155;">Màu sắc</label>
                            <input type="text" name="mau" class="form-control rounded-3"
                                   value="<?= htmlspecialchars($product->mau ?? '') ?>" style="padding:10px 14px;">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" style="color:#334155;">Danh mục <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select rounded-3" required style="padding:10px 14px;">
                                <option value="">-- Chọn danh mục --</option>
                                <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat->id ?>" <?= ($product->category_id == $cat->id) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat->name) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" style="color:#334155;">Hình ảnh hiện tại</label>
                            <?php if (!empty($product->image)): ?>
                                <div class="d-flex align-items-center gap-3 mb-2">
                                    <img src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars(basename($product->image)) ?>"
                                         style="width:90px;height:90px;object-fit:cover;border-radius:12px;border:2px solid #e2e8f0;">
                                    <span style="font-size:13px;color:#64748b;">Ảnh đang hiển thị</span>
                                </div>
                            <?php else: ?>
                                <div class="mb-2 text-muted" style="font-size:13px;"><i class="bi bi-image me-1"></i>Chưa có hình ảnh</div>
                            <?php endif; ?>
                            <div class="border rounded-3 p-3" style="background:#f8faff;border-style:dashed!important;border-color:#cbd5e1!important;">
                                <input type="file" name="image" class="form-control border-0 bg-transparent" accept="image/*">
                                <p class="text-muted mt-2 mb-0" style="font-size:12px;">
                                    <i class="bi bi-info-circle me-1"></i>Để trống nếu muốn giữ ảnh cũ.
                                </p>
                            </div>
                        </div>
                        <div class="col-12 pt-2">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-warning d-flex align-items-center gap-2 px-4" style="padding-top:10px;padding-bottom:10px;">
                                    <i class="bi bi-check-circle-fill"></i> Lưu thay đổi
                                </button>
                                <a href="<?= BASE_URL ?>/Product" class="btn btn-outline-secondary" style="padding:10px 20px;">Hủy</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include BASE_PATH . '/app/views/shares/footer.php'; ?>
