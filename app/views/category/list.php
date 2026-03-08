<?php include BASE_PATH . '/app/views/shares/header.php'; ?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <p style="font-size:12px;font-weight:700;color:#ff6b35;text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">
                <i class="bi bi-tag-fill"></i> Quản lý
            </p>
            <h2 style="font-size:1.5rem;font-weight:800;color:#0f172a;margin-bottom:0;">Danh sách <span style="color:#ff6b35;">Danh mục</span></h2>
            <div style="width:50px;height:4px;background:linear-gradient(90deg,#ff6b35,#0d6efd);border-radius:2px;margin-top:8px;"></div>
        </div>
        <a href="<?= BASE_URL ?>/Category/add" class="btn btn-success d-flex align-items-center gap-2">
            <i class="bi bi-folder-plus"></i> Thêm danh mục
        </a>
    </div>

    <?php if (empty($categories)): ?>
        <div class="text-center py-5">
            <div style="width:100px;height:100px;background:#f0f4f8;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
                <i class="bi bi-folder2-open" style="font-size:48px;color:#cbd5e1;"></i>
            </div>
            <h5 style="color:#64748b;font-weight:600;">Chưa có danh mục nào</h5>
            <p style="color:#94a3b8;font-size:14px;">Hãy thêm danh mục đầu tiên!</p>
            <a href="<?= BASE_URL ?>/Category/add" class="btn btn-success mt-2">
                <i class="bi bi-folder-plus me-1"></i> Thêm danh mục
            </a>
        </div>
    <?php else: ?>
        <div class="card border-0 overflow-hidden" style="border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.05);">
            <table class="table table-hover align-middle mb-0">
                <thead style="background:#0f172a;color:#fff;">
                    <tr>
                        <th style="width:60px;padding:13px 18px;font-weight:600;font-size:13px;">ID</th>
                        <th style="padding:13px 18px;font-weight:600;font-size:13px;">Tên danh mục</th>
                        <th style="padding:13px 18px;font-weight:600;font-size:13px;">Mô tả</th>
                        <th style="width:120px;padding:13px 18px;text-align:center;font-weight:600;font-size:13px;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $category): ?>
                    <tr style="border-bottom:1px solid #e9ecef;">
                        <td style="padding:12px 18px;color:#64748b;font-weight:600;font-size:12px;">#<?= htmlspecialchars($category->id) ?></td>
                        <td style="padding:12px 18px;">
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:32px;height:32px;background:linear-gradient(135deg,#0d6efd,#0a58ca);border-radius:6px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                    <i class="bi bi-tag-fill" style="color:#fff;font-size:13px;"></i>
                                </div>
                                <strong style="color:#1e293b;font-size:13px;"><?= htmlspecialchars($category->name) ?></strong>
                            </div>
                        </td>
                        <td style="padding:12px 18px;color:#94a3b8;font-size:12px;"><?= htmlspecialchars($category->description ?? '') ?></td>
                        <td style="padding:12px 18px;text-align:center;">
                            <a href="<?= BASE_URL ?>/Category/edit/<?= $category->id ?>" class="btn btn-sm" title="Sửa" style="background:#f0f4f8;color:#f59e0b;border:none;border-radius:6px;width:32px;height:32px;padding:0;display:inline-flex;align-items:center;justify-content:center;">
                                <i class="bi bi-pencil" style="font-size:13px;"></i>
                            </a>
                            <a href="<?= BASE_URL ?>/Category/delete/<?= $category->id ?>" class="btn btn-sm" title="Xóa" style="background:#f0f4f8;color:#ff6b35;border:none;border-radius:6px;width:32px;height:32px;padding:0;display:inline-flex;align-items:center;justify-content:center;margin-left:6px;"
                               onclick="return confirm('Bạn có chắc muốn xóa danh mục này?')">
                                <i class="bi bi-trash" style="font-size:13px;"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include BASE_PATH . '/app/views/shares/footer.php'; ?>
