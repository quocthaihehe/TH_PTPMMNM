<?php include BASE_PATH . '/app/views/shares/header.php'; ?>

<style>
    .form-section {
        background: #fff;
        border-radius: 8px;
        padding: 26px;
        margin-bottom: 24px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        border: 1px solid #e9ecef;
    }
    .form-section-title {
        font-size: 15px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .form-section-title i {
        font-size: 18px;
        color: #ff6b35;
    }
    .form-group {
        margin-bottom: 16px;
    }
    .form-group:last-child {
        margin-bottom: 0;
    }
    .form-label {
        font-weight: 600;
        color: #334155;
        font-size: 13px;
        margin-bottom: 7px;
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
        padding: 10px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        font-size: 13px;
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
        border-color: #ff6b35;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(255, 107, 53, 0.1);
    }
    .help-text {
        font-size: 11px;
        color: #94a3b8;
        margin-top: 5px;
    }
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }
    @media (max-width: 768px) {
        .form-row {
            grid-template-columns: 1fr;
        }
    }
    .image-upload-zone {
        border: 2px dashed #cbd5e1;
        border-radius: 8px;
        padding: 24px;
        text-align: center;
        background: #f8faff;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .image-upload-zone:hover {
        border-color: #ff6b35;
        background: rgba(255, 107, 53, 0.02);
    }
    .image-upload-zone.has-file {
        border-color: #10b981;
        background: rgba(16, 185, 129, 0.02);
    }
    .image-upload-zone i {
        font-size: 28px;
        color: #cbd5e1;
        display: block;
        margin-bottom: 8px;
    }
    .image-upload-zone.has-file i {
        color: #10b981;
        font-size: 32px;
    }
    .image-upload-zone p {
        margin: 0;
        font-size: 13px;
        font-weight: 600;
        color: #64748b;
    }
    .image-upload-zone.has-file p {
        color: #10b981;
    }
    .image-upload-zone input[type="file"] {
        display: none;
    }
    .error-alert {
        background: #fee2e2;
        border: 1px solid #fecaca;
        color: #991b1b;
        padding: 14px;
        border-radius: 8px;
        margin-bottom: 24px;
        font-size: 13px;
    }
    .error-alert ul {
        margin: 0;
        padding-left: 20px;
    }
    .error-alert li {
        margin: 5px 0;
    }
    .button-group {
        display: flex;
        gap: 12px;
        margin-top: 26px;
        padding-top: 20px;
        border-top: 1px solid #e9ecef;
    }
    .btn-submit {
        background: linear-gradient(135deg, #0d6efd, #0a58ca);
        color: #fff;
        border: none;
        padding: 10px 24px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 13px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
    }
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(13, 110, 253, 0.25);
    }
    .btn-submit i {
        font-size: 15px;
    }
    .btn-cancel {
        background: transparent;
        color: #64748b;
        border: 1px solid #e2e8f0;
        padding: 10px 20px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .btn-cancel:hover {
        border-color: #cbd5e1;
        color: #475569;
        background: #f8faff;
    }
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
    .page-header-title {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 0;
    }
    .page-header-title i {
        font-size: 28px;
        color: #ff6b35;
    }
    .page-header-title h1 {
        font-size: 26px;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
    }
    .page-header-subtitle {
        color: #94a3b8;
        font-size: 13px;
        margin-top: 4px;
    }
</style>

<div class="container py-4">
    <div class="page-header">
        <div class="page-header-title">
            <div>
                <h1>Thêm sản phẩm mới</h1>
                <p class="page-header-subtitle">Tạo sản phẩm mới cho cửa hàng của bạn</p>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-lg-10">
            <?php if (!empty($errors)): ?>
            <div class="error-alert">
                <ul>
                    <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <form method="POST" action="<?= BASE_URL ?>/Product/save" enctype="multipart/form-data">
                
                <!-- Thông tin cơ bản -->
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="bi bi-info-circle-fill"></i>
                        Thông tin cơ bản
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            Tên sản phẩm
                            <span class="required">*</span>
                        </label>
                        <div class="form-control-wrapper">
                            <input type="text" name="name" placeholder="Ví dụ: iPhone 16 Pro Max" required>
                        </div>
                        <p class="help-text">Tên sản phẩm của bạn sẽ hiển thị trên danh sách sản phẩm</p>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Mô tả sản phẩm
                            <span class="required">*</span>
                        </label>
                        <div class="form-control-wrapper">
                            <textarea name="description" rows="5" placeholder="Mô tả chi tiết về sản phẩm, tính năng, ưu điểm..." required></textarea>
                        </div>
                        <p class="help-text">Mô tả chi tiết giúp khách hàng hiểu rõ hơn về sản phẩm</p>
                    </div>
                </div>

                <!-- Giá và danh mục -->
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="bi bi-tags-fill"></i>
                        Giá và phân loại
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">
                                Giá bán (VNĐ)
                                <span class="required">*</span>
                            </label>
                            <div class="form-control-wrapper">
                                <input type="number" name="price" placeholder="0" step="1000" min="0" required>
                            </div>
                            <p class="help-text">Nhập giá bán của sản phẩm</p>
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                Màu sắc
                            </label>
                            <div class="form-control-wrapper">
                                <input type="text" name="mau" placeholder="Ví dụ: Đen, Bạc, Vàng...">
                            </div>
                            <p class="help-text">Màu sắc của sản phẩm (tùy chọn)</p>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Danh mục
                            <span class="required">*</span>
                        </label>
                        <div class="form-control-wrapper">
                            <select name="category_id" required>
                                <option value="">-- Chọn danh mục --</option>
                                <?php foreach ($categories as $category): ?>
                                <option value="<?php echo htmlspecialchars($category->id); ?>">
                                    <?php echo htmlspecialchars($category->name); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <p class="help-text">Chọn danh mục để phân loại sản phẩm</p>
                    </div>
                </div>

                <!-- Hình ảnh -->
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="bi bi-image-fill"></i>
                        Hình ảnh sản phẩm
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Tải lên hình ảnh</label>
                        <div class="image-upload-zone" id="imageUploadZone">
                            <i class="bi bi-cloud-arrow-up"></i>
                            <p id="uploadText">Kéo thả hình ảnh hoặc bấm để chọn</p>
                            <input type="file" id="image" name="image" accept="image/*">
                        </div>
                        <p class="help-text">Hỗ trợ JPG, PNG, GIF. Kích thước tối đa 10MB</p>
                    </div>
                </div>

                <!-- Nút hành động -->
                <div class="button-group">
                    <button type="submit" class="btn-submit">
                        <i class="bi bi-check-circle-fill"></i>
                        Thêm sản phẩm
                    </button>
                    <a href="<?= BASE_URL ?>/Product" class="btn-cancel">
                        <i class="bi bi-arrow-left"></i>
                        Hủy
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const imageUploadZone = document.getElementById('imageUploadZone');
    const imageInput = document.getElementById('image');
    const uploadText = document.getElementById('uploadText');

    imageUploadZone.addEventListener('click', () => imageInput.click());

    imageUploadZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        imageUploadZone.style.borderColor = '#0d6efd';
        imageUploadZone.style.background = 'rgba(13, 110, 253, 0.05)';
    });

    imageUploadZone.addEventListener('dragleave', () => {
        imageUploadZone.style.borderColor = '#cbd5e1';
        imageUploadZone.style.background = '#f8faff';
    });

    imageUploadZone.addEventListener('drop', (e) => {
        e.preventDefault();
        imageUploadZone.style.borderColor = '#cbd5e1';
        imageUploadZone.style.background = '#f8faff';
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            imageInput.files = files;
            updateUploadUI();
        }
    });

    imageInput.addEventListener('change', updateUploadUI);

    function updateUploadUI() {
        if (imageInput.files.length > 0) {
            const fileName = imageInput.files[0].name;
            uploadText.textContent = fileName;
            imageUploadZone.classList.add('has-file');
        } else {
            uploadText.textContent = 'Kéo thả hình ảnh hoặc bấm để chọn';
            imageUploadZone.classList.remove('has-file');
        }
    }
</script>

<?php include BASE_PATH . '/app/views/shares/footer.php'; ?>
