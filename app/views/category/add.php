<?php include BASE_PATH . '/app/views/shares/header.php'; ?>

<style>
    .form-section {
        background: #fff;
        border-radius: 16px;
        padding: 28px;
        margin-bottom: 24px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        border: 1px solid #e9ecef;
    }
    .form-section-title {
        font-size: 16px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .form-section-title i {
        font-size: 20px;
        color: #ff6b35;
    }
    .form-group {
        margin-bottom: 18px;
    }
    .form-group:last-child {
        margin-bottom: 0;
    }
    .form-label {
        font-weight: 600;
        color: #334155;
        font-size: 14px;
        margin-bottom: 8px;
        display: block;
    }
    .form-label .required {
        color: #dc3545;
        margin-left: 3px;
    }
    .form-control-wrapper {
        position: relative;
    }
    .form-control-wrapper input,
    .form-control-wrapper textarea,
    .form-control-wrapper select {
        width: 100%;
        padding: 12px 14px;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        font-size: 14px;
        font-family: 'Inter', sans-serif;
        transition: all 0.3s ease;
        background: #f8faff;
    }
    .form-control-wrapper input::placeholder,
    .form-control-wrapper textarea::placeholder {
        color: #cbd5e1;
    }
    .form-control-wrapper input:focus,
    .form-control-wrapper textarea:focus,
    .form-control-wrapper select:focus {
        outline: none;
        border-color: #0d6efd;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.1);
    }
    .help-text {
        font-size: 12px;
        color: #94a3b8;
        margin-top: 6px;
    }
    .category-preview {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
        gap: 12px;
        margin-top: 12px;
    }
    .category-color-item {
        width: 100%;
        aspect-ratio: 1;
        border-radius: 12px;
        cursor: pointer;
        border: 2px solid transparent;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        color: #fff;
        font-size: 12px;
    }
    .category-color-item:hover {
        transform: scale(1.05);
    }
    .category-color-item.selected {
        border-color: #fff;
        box-shadow: 0 0 0 2px #fff, 0 0 0 4px currentColor;
    }
    .button-group {
        display: flex;
        gap: 12px;
        margin-top: 28px;
        padding-top: 24px;
        border-top: 1px solid #e9ecef;
    }
    .btn-submit {
        background: linear-gradient(135deg, #0d6efd, #0a58ca);
        color: #fff;
        border: none;
        padding: 12px 32px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
    }
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3);
    }
    .btn-submit i {
        font-size: 16px;
    }
    .btn-cancel {
        background: transparent;
        color: #64748b;
        border: 1.5px solid #e2e8f0;
        padding: 12px 32px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
    }
    .btn-cancel:hover {
        border-color: #cbd5e1;
        color: #1e293b;
        background: #f8faff;
    }
    .page-header {
        padding: 32px 0 24px;
        border-bottom: 1px solid #e9ecef;
        margin-bottom: 32px;
    }
    .page-header-content {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .page-header-icon {
        font-size: 28px;
        color: #ff6b35;
    }
    .page-header-title h1 {
        font-size: 26px;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
    }
    .page-header-title p {
        color: #94a3b8;
        font-size: 13px;
        margin: 4px 0 0 0;
    }
    .stats-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 24px;
    }
    .stat-card {
        background: linear-gradient(135deg, #f8faff, #f0f4f8);
        border: 1px solid #e9ecef;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
    }
    .stat-card-value {
        font-size: 24px;
        font-weight: 800;
        color: #0d6efd;
        margin-bottom: 4px;
    }
    .stat-card-label {
        font-size: 12px;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 600;
    }
    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="container py-4">
    <div class="page-header">
        <div class="page-header-content">
            <div class="page-header-icon">
                <i class="bi bi-folder-plus-fill"></i>
            </div>
            <div class="page-header-title">
                <h1>Thêm danh mục mới</h1>
                <p>Tạo danh mục để phân loại sản phẩm<p>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-lg-9">
            
            <!-- Thông tin cơ bản -->
            <div class="form-section">
                <div class="form-section-title">
                    <i class="bi bi-info-circle-fill"></i>
                    Thông tin danh mục
                </div>

                <form method="POST" action="<?= BASE_URL ?>/Category/save">
                    
                    <div class="form-group">
                        <label class="form-label">
                            Tên danh mục
                            <span class="required">*</span>
                        </label>
                        <div class="form-control-wrapper">
                            <input type="text" name="name" placeholder="Ví dụ: Điện thoại, Laptop, Phụ kiện..." 
                                   required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                        </div>
                        <p class="help-text">Tên danh mục sẽ được hiển thị trên trang chủ và menu điều hướng</p>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Mô tả danh mục
                            <span class="required">*</span>
                        </label>
                        <div class="form-control-wrapper">
                            <textarea name="description" rows="5" placeholder="Mô tả chi tiết về danh mục này, gồm những sản phẩm như nào..." 
                                      required><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                        </div>
                        <p class="help-text">Mô tả sẽ giúp khách hàng hiểu rõ hơn về loại sản phẩm trong danh mục này</p>
                    </div>

                    <!-- Nút hành động -->
                    <div class="button-group">
                        <button type="submit" class="btn-submit">
                            <i class="bi bi-check-circle-fill"></i>
                            Thêm danh mục
                        </button>
                        <a href="<?= BASE_URL ?>/Category" class="btn-cancel">
                            <i class="bi bi-arrow-left"></i>
                            Quay lại
                        </a>
                    </div>

                </form>
            </div>

            <!-- Mẹo và hướng dẫn -->
            <div class="form-section" style="background: linear-gradient(135deg, #f0fdf4 0%, #f8faff 100%); border-color: #d1fae5;">
                <div class="form-section-title" style="color: #10b981;">
                    <i class="bi bi-lightbulb-fill" style="color: #fbbf24;"></i>
                    Mẹo tạo danh mục hiệu quả
                </div>
                <ul style="margin: 0; padding-left: 20px; color: #047857; line-height: 1.8;">
                    <li>Sử dụng tên danh mục ngắn gọn, dễ nhớ</li>
                    <li>Viết mô tả rõ ràng về loại sản phẩm trong danh mục</li>
                    <li>Đảm bảo tên danh mục không bị trùng lặp</li>
                    <li>Sắp xếp các danh mục theo logic của cửa hàng</li>
                </ul>
            </div>

        </div>
    </div>
</div>

<?php include BASE_PATH . '/app/views/shares/footer.php'; ?>

