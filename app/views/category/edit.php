<?php include BASE_PATH . '/app/views/shares/header.php'; ?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-7">
            <div class="d-flex align-items-center gap-3 mb-4">
                <a href="<?= BASE_URL ?>/Category" style="width:38px;height:38px;background:#f1f5f9;border-radius:10px;display:flex;align-items:center;justify-content:center;color:#64748b;text-decoration:none;">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <div>
                    <h2 style="font-size:1.4rem;font-weight:800;color:#0f172a;margin:0;">Chỉnh sửa danh mục</h2>
                    <p style="color:#94a3b8;font-size:13px;margin:0;">Cập nhật thông tin danh mục #<?= htmlspecialchars($category->id) ?></p>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4">
                <form method="POST" action="<?= BASE_URL ?>/Category/update">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($category->id) ?>">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="color:#334155;">Tên danh mục <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control rounded-3" required
                               value="<?= htmlspecialchars($category->name) ?>" style="padding:10px 14px;">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold" style="color:#334155;">Mô tả</label>
                        <textarea name="description" class="form-control rounded-3" rows="4"
                                  style="padding:10px 14px;"><?= htmlspecialchars($category->description ?? '') ?></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning d-flex align-items-center gap-2 px-4">
                            <i class="bi bi-check-circle-fill"></i> Lưu thay đổi
                        </button>
                        <a href="<?= BASE_URL ?>/Category" class="btn btn-outline-secondary">Hủy</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include BASE_PATH . '/app/views/shares/footer.php'; ?>
