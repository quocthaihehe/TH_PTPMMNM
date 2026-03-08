<?php include BASE_PATH . '/app/views/shares/header.php'; ?>

<!-- ===== PAGE HERO ===== -->
<div style="background:linear-gradient(135deg,#0f172a 0%,#1e3a5f 100%);padding:48px 0 36px;">
    <div class="container">
        <h1 style="font-size:2rem;font-weight:800;color:#fff;margin:0 0 8px 0;">
            Thanh toán đơn hàng
        </h1>
        <p style="font-size:15px;color:rgba(255,255,255,0.7);margin:0;">
            Hoàn tất thông tin để tiếp tục
        </p>
    </div>
</div>

<!-- ===== PROGRESS BAR ===== -->
<div style="background:#fff;border-bottom:1px solid #e9ecef;position:sticky;top:105px;z-index:50;">
    <div class="container">
        <div style="display:flex;align-items:center;justify-content:center;padding:24px 0;">
            <!-- Step 1 -->
            <div style="display:flex;align-items:center;gap:8px;">
                <div style="width:40px;height:40px;border-radius:50%;background:#ff6b35;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px;">
                    1
                </div>
                <span style="font-weight:600;color:#0f172a;font-size:14px;">THÔNG TIN</span>
            </div>

            <!-- Divider -->
            <div style="width:60px;height:2px;background:#ff6b35;margin:0 16px;"></div>

            <!-- Step 2 -->
            <div style="display:flex;align-items:center;gap:8px;">
                <div style="width:40px;height:40px;border-radius:50%;background:#e2e8f0;color:#94a3b8;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px;">
                    2
                </div>
                <span style="font-weight:600;color:#94a3b8;font-size:14px;">THANH TOÁN</span>
            </div>
        </div>
    </div>
</div>

<!-- ===== CONTENT ===== -->
<div class="container py-5" style="margin-bottom:120px;">
    <div class="row g-4">
        <!-- Left: Form -->
        <div class="col-12 col-lg-8">
            <form method="POST" id="checkoutForm">
                <!-- Order Summary Card -->
                <div style="background:#fff;border-radius:8px;padding:20px;margin-bottom:24px;box-shadow:0 2px 8px rgba(0,0,0,0.06);">
                    <h5 style="font-size:14px;font-weight:800;color:#0f172a;margin:0 0 16px 0;text-transform:uppercase;letter-spacing:0.5px;">
                        📋 Tóm tắt đơn hàng
                    </h5>
                    <div style="max-height:150px;overflow-y:auto;">
                        <?php foreach ($cartData['items'] as $item): ?>
                        <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px solid #f1f5f9;font-size:13px;">
                            <div style="flex:1;">
                                <strong style="color:#0f172a;"><?= htmlspecialchars(substr($item->name, 0, 30)) ?></strong>
                                <span style="color:#64748b;margin-left:8px;">x<?= $item->quantity ?></span>
                            </div>
                            <span style="color:#ff6b35;font-weight:700;">
                                <?= number_format($item->subtotal, 0, ',', '.') ?> ₫
                            </span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div style="padding-top:12px;border-top:2px solid #e9ecef;display:flex;justify-content:space-between;margin-top:12px;">
                        <span style="font-weight:700;color:#0f172a;">Tổng cộng</span>
                        <span style="font-size:18px;font-weight:800;color:#ff6b35;">
                            <?= number_format($cartData['totalPrice'], 0, ',', '.') ?> ₫
                        </span>
                    </div>
                </div>

                <!-- Customer Info Section -->
                <div style="background:#fff;border-radius:8px;padding:24px;margin-bottom:24px;box-shadow:0 2px 8px rgba(0,0,0,0.06);">
                    <h5 style="font-size:14px;font-weight:800;color:#0f172a;margin:0 0 20px 0;text-transform:uppercase;letter-spacing:0.5px;">
                        👤 Thông tin khách hàng
                    </h5>

                    <div class="row g-3">
                        <!-- Name -->
                        <div class="col-12">
                            <label style="display:block;font-size:12px;font-weight:700;color:#0f172a;margin-bottom:8px;text-transform:uppercase;letter-spacing:0.5px;">
                                Họ và tên <span style="color:#ff6b35;">*</span>
                            </label>
                            <input type="text" name="name" class="form-control" placeholder="Nguyễn Văn A" style="border:1px solid #e2e8f0;border-radius:6px;padding:10px 12px;font-size:14px;<?php if (isset($_SESSION['checkout_errors']['name'])): ?>border-color:#ff6b35;<?php endif; ?>" value="<?= isset($_SESSION['checkout']['name']) ? htmlspecialchars($_SESSION['checkout']['name']) : '' ?>" required />
                            <?php if (isset($_SESSION['checkout_errors']['name'])): ?>
                            <small style="color:#ff6b35;">❌ <?= $_SESSION['checkout_errors']['name'] ?></small>
                            <?php endif; ?>
                        </div>

                        <!-- Phone & Email -->
                        <div class="col-12 col-md-6">
                            <label style="display:block;font-size:12px;font-weight:700;color:#0f172a;margin-bottom:8px;text-transform:uppercase;letter-spacing:0.5px;">
                                Số điện thoại <span style="color:#ff6b35;">*</span>
                            </label>
                            <input type="tel" name="phone" class="form-control" placeholder="0123456789" style="border:1px solid #e2e8f0;border-radius:6px;padding:10px 12px;font-size:14px;<?php if (isset($_SESSION['checkout_errors']['phone'])): ?>border-color:#ff6b35;<?php endif; ?>" value="<?= isset($_SESSION['checkout']['phone']) ? htmlspecialchars($_SESSION['checkout']['phone']) : '' ?>" required />
                            <?php if (isset($_SESSION['checkout_errors']['phone'])): ?>
                            <small style="color:#ff6b35;">❌ <?= $_SESSION['checkout_errors']['phone'] ?></small>
                            <?php endif; ?>
                        </div>

                        <div class="col-12 col-md-6">
                            <label style="display:block;font-size:12px;font-weight:700;color:#0f172a;margin-bottom:8px;text-transform:uppercase;letter-spacing:0.5px;">
                                Email <span style="color:#ff6b35;">*</span>
                            </label>
                            <input type="email" name="email" class="form-control" placeholder="your@email.com" style="border:1px solid #e2e8f0;border-radius:6px;padding:10px 12px;font-size:14px;<?php if (isset($_SESSION['checkout_errors']['email'])): ?>border-color:#ff6b35;<?php endif; ?>" value="<?= isset($_SESSION['checkout']['email']) ? htmlspecialchars($_SESSION['checkout']['email']) : '' ?>" required />
                            <?php if (isset($_SESSION['checkout_errors']['email'])): ?>
                            <small style="color:#ff6b35;">❌ <?= $_SESSION['checkout_errors']['email'] ?></small>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Delivery Method Section -->
                <div style="background:#fff;border-radius:8px;padding:24px;margin-bottom:24px;box-shadow:0 2px 8px rgba(0,0,0,0.06);">
                    <h5 style="font-size:14px;font-weight:800;color:#0f172a;margin:0 0 20px 0;text-transform:uppercase;letter-spacing:0.5px;">
                        📦 Phương thức nhận hàng
                    </h5>

                    <!-- Delivery Options -->
                    <div style="display:flex;gap:16px;margin-bottom:24px;">
                        <!-- Store Pickup -->
                        <label style="flex:1;padding:16px;border:2px solid #e2e8f0;border-radius:8px;cursor:pointer;transition:all 0.2s;" id="storeLabel">
                            <input type="radio" name="delivery" value="store" style="accent-color:#ff6b35;margin-right:8px;" <?= (isset($_SESSION['checkout']['delivery']) && $_SESSION['checkout']['delivery'] === 'store') ? 'checked' : '' ?> />
                            <strong style="color:#0f172a;">Nhận tại cửa hàng</strong>
                            <p style="color:#64748b;font-size:13px;margin:4px 0 0 0;">Miễn phí, nhận ngay hôm nay</p>
                        </label>

                        <!-- Delivery -->
                        <label style="flex:1;padding:16px;border:2px solid #e2e8f0;border-radius:8px;cursor:pointer;transition:all 0.2s;" id="deliveryLabel">
                            <input type="radio" name="delivery" value="delivery" style="accent-color:#ff6b35;margin-right:8px;" <?= (isset($_SESSION['checkout']['delivery']) && $_SESSION['checkout']['delivery'] === 'delivery') ? 'checked' : '' ?> />
                            <strong style="color:#0f172a;">Giao hàng tận nơi</strong>
                            <p style="font-size:13px;margin:4px 0 0 0;color:#64748b;">Phí vận chuyển: Miễn phí</p>
                        </label>
                    </div>

                    <!-- Address Fields -->
                    <div id="addressFields" style="display:<?= (isset($_SESSION['checkout']['delivery']) && $_SESSION['checkout']['delivery'] === 'delivery') ? 'block' : 'none' ?>;">
                        <div class="row g-3" style="margin-bottom:20px;">
                            <div class="col-12 col-md-4">
                                <label style="display:block;font-size:12px;font-weight:700;color:#0f172a;margin-bottom:8px;text-transform:uppercase;letter-spacing:0.5px;">
                                    Tỉnh/Thành phố
                                </label>
                                <select name="province" class="form-control" style="border:1px solid #e2e8f0;border-radius:6px;padding:10px 12px;font-size:14px;">
                                    <option value="">-- Chọn --</option>
                                    <option value="tp-hcm" <?= (isset($_SESSION['checkout']['province']) && $_SESSION['checkout']['province'] === 'tp-hcm') ? 'selected' : '' ?>>TP. Hồ Chí Minh</option>
                                    <option value="ha-noi" <?= (isset($_SESSION['checkout']['province']) && $_SESSION['checkout']['province'] === 'ha-noi') ? 'selected' : '' ?>>Hà Nội</option>
                                    <option value="da-nang" <?= (isset($_SESSION['checkout']['province']) && $_SESSION['checkout']['province'] === 'da-nang') ? 'selected' : '' ?>>Đà Nẵng</option>
                                    <option value="hai-phong" <?= (isset($_SESSION['checkout']['province']) && $_SESSION['checkout']['province'] === 'hai-phong') ? 'selected' : '' ?>>Hải Phòng</option>
                                </select>
                            </div>

                            <div class="col-12 col-md-4">
                                <label style="display:block;font-size:12px;font-weight:700;color:#0f172a;margin-bottom:8px;text-transform:uppercase;letter-spacing:0.5px;">
                                    Quận/Huyện
                                </label>
                                <select name="district" class="form-control" style="border:1px solid #e2e8f0;border-radius:6px;padding:10px 12px;font-size:14px;">
                                    <option value="">-- Chọn --</option>
                                    <option value="q1" <?= (isset($_SESSION['checkout']['district']) && $_SESSION['checkout']['district'] === 'q1') ? 'selected' : '' ?>>Quận 1</option>
                                    <option value="q2" <?= (isset($_SESSION['checkout']['district']) && $_SESSION['checkout']['district'] === 'q2') ? 'selected' : '' ?>>Quận 2</option>
                                    <option value="q3" <?= (isset($_SESSION['checkout']['district']) && $_SESSION['checkout']['district'] === 'q3') ? 'selected' : '' ?>>Quận 3</option>
                                </select>
                            </div>

                            <div class="col-12 col-md-4">
                                <label style="display:block;font-size:12px;font-weight:700;color:#0f172a;margin-bottom:8px;text-transform:uppercase;letter-spacing:0.5px;">
                                    Phường/Xã
                                </label>
                                <select name="ward" class="form-control" style="border:1px solid #e2e8f0;border-radius:6px;padding:10px 12px;font-size:14px;">
                                    <option value="">-- Chọn --</option>
                                    <option value="p1" <?= (isset($_SESSION['checkout']['ward']) && $_SESSION['checkout']['ward'] === 'p1') ? 'selected' : '' ?>>Phường 1</option>
                                    <option value="p2" <?= (isset($_SESSION['checkout']['ward']) && $_SESSION['checkout']['ward'] === 'p2') ? 'selected' : '' ?>>Phường 2</option>
                                </select>
                            </div>
                        </div>

                        <div style="margin-bottom:20px;">
                            <label style="display:block;font-size:12px;font-weight:700;color:#0f172a;margin-bottom:8px;text-transform:uppercase;letter-spacing:0.5px;">
                                Địa chỉ cụ thể
                            </label>
                            <input type="text" name="address" class="form-control" placeholder="Số nhà, đường phố..." style="border:1px solid #e2e8f0;border-radius:6px;padding:10px 12px;font-size:14px;" value="<?= isset($_SESSION['checkout']['address']) ? htmlspecialchars($_SESSION['checkout']['address']) : '' ?>" />
                        </div>
                    </div>

                    <!-- Notes -->
                    <div>
                        <label style="display:block;font-size:12px;font-weight:700;color:#0f172a;margin-bottom:8px;text-transform:uppercase;letter-spacing:0.5px;">
                            Ghi chú đơn hàng
                        </label>
                        <textarea name="notes" class="form-control" rows="3" placeholder="Ghi chú thêm (tùy chọn)" style="border:1px solid #e2e8f0;border-radius:6px;padding:10px 12px;font-size:14px;font-family:inherit;resize:vertical;"></textarea>
                    </div>
                </div>

                <!-- Continue Button -->
                <button type="submit" class="btn w-100" style="background:#ff6b35;color:#fff;border:none;border-radius:6px;padding:14px 24px;font-weight:700;font-size:15px;text-transform:uppercase;letter-spacing:0.5px;cursor:pointer;transition:all 0.2s;">
                    <i class="bi bi-arrow-right me-2"></i> Tiếp tục đến thanh toán
                </button>
            </form>

            <?php if (isset($_SESSION['checkout_errors']['address'])): ?>
            <div style="margin-top:16px;padding:12px 16px;background:#ffe0db;border-left:4px solid #ff6b35;border-radius:6px;color:#ff6b35;font-size:13px;">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?= $_SESSION['checkout_errors']['address'] ?>
            </div>
            <?php endif; ?>

            <?php unset($_SESSION['checkout_errors']); ?>
        </div>

        <!-- Right: Price Summary -->
        <div class="col-12 col-lg-4">
            <div style="background:#fff;border-radius:8px;padding:24px;box-shadow:0 2px 8px rgba(0,0,0,0.06);position:sticky;top:220px;">
                <h5 style="font-size:14px;font-weight:800;color:#0f172a;margin:0 0 20px 0;">
                    💰 Chi tiết thanh toán
                </h5>

                <div style="margin-bottom:16px;padding-bottom:16px;border-bottom:1px solid #e9ecef;">
                    <div style="display:flex;justify-content:space-between;margin-bottom:10px;font-size:13px;">
                        <span style="color:#64748b;">Tạm tính:</span>
                        <span style="font-weight:700;color:#0f172a;"><?= number_format($cartData['totalPrice'], 0, ',', '.') ?> ₫</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;margin-bottom:10px;font-size:13px;">
                        <span style="color:#64748b;">Phí vận chuyển:</span>
                        <span style="font-weight:700;color:#10b981;">Miễn phí</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:13px;">
                        <span style="color:#64748b;">Chiết khấu:</span>
                        <span style="font-weight:700;color:#10b981;">-0 ₫</span>
                    </div>
                </div>

                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
                    <span style="color:#0f172a;font-weight:700;">Tổng cộng</span>
                    <span style="font-size:24px;font-weight:800;color:#ff6b35;">
                        <?= number_format($cartData['totalPrice'], 0, ',', '.') ?> ₫
                    </span>
                </div>

                <div style="background:#f8fafc;border-radius:6px;padding:12px;font-size:12px;color:#64748b;">
                    <i class="bi bi-shield-check me-2"></i>
                    Thanh toán an toàn & được bảo vệ
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Toggle address fields based on delivery method
document.querySelectorAll('input[name="delivery"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const addressFields = document.getElementById('addressFields');
        const storeLabel = document.getElementById('storeLabel');
        const deliveryLabel = document.getElementById('deliveryLabel');
        
        if (this.value === 'delivery') {
            addressFields.style.display = 'block';
            deliveryLabel.style.borderColor = '#ff6b35';
            deliveryLabel.style.background = '#fff8f6';
            storeLabel.style.borderColor = '#e2e8f0';
            storeLabel.style.background = '#fff';
        } else {
            addressFields.style.display = 'none';
            storeLabel.style.borderColor = '#ff6b35';
            storeLabel.style.background = '#fff8f6';
            deliveryLabel.style.borderColor = '#e2e8f0';
            deliveryLabel.style.background = '#fff';
        }
    });
});

// Form focus effects
document.querySelectorAll('input[type="text"], input[type="email"], input[type="tel"], select, textarea').forEach(input => {
    input.addEventListener('focus', function() {
        this.style.borderColor = '#ff6b35';
        this.style.boxShadow = '0 0 0 3px rgba(255, 107, 53, 0.1)';
    });
    input.addEventListener('blur', function() {
        this.style.borderColor = '#e2e8f0';
        this.style.boxShadow = 'none';
    });
});

// Initialize delivery method display on load
window.addEventListener('load', function() {
    const selectedDelivery = document.querySelector('input[name="delivery"]:checked');
    if (selectedDelivery && selectedDelivery.value === 'delivery') {
        document.getElementById('addressFields').style.display = 'block';
    }
});
</script>

<?php include BASE_PATH . '/app/views/shares/footer.php'; ?>
