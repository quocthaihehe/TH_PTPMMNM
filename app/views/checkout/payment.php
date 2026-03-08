<?php include BASE_PATH . '/app/views/shares/header.php'; ?>

<!-- ===== PAGE HERO ===== -->
<div style="background:linear-gradient(135deg,#0f172a 0%,#1e3a5f 100%);padding:48px 0 36px;">
    <div class="container">
        <h1 style="font-size:2rem;font-weight:800;color:#fff;margin:0 0 8px 0;">
            Chọn phương thức thanh toán
        </h1>
        <p style="font-size:15px;color:rgba(255,255,255,0.7);margin:0;">
            Hoàn tất quá trình thanh toán
        </p>
    </div>
</div>

<!-- ===== PROGRESS BAR ===== -->
<div style="background:#fff;border-bottom:1px solid #e9ecef;position:sticky;top:105px;z-index:50;">
    <div class="container">
        <div style="display:flex;align-items:center;justify-content:center;padding:24px 0;">
            <!-- Step 1 -->
            <div style="display:flex;align-items:center;gap:8px;">
                <div style="width:40px;height:40px;border-radius:50%;background:#10b981;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px;">
                    ✓
                </div>
                <span style="font-weight:600;color:#64748b;font-size:14px;">THÔNG TIN</span>
            </div>

            <!-- Divider -->
            <div style="width:60px;height:2px;background:#ff6b35;margin:0 16px;"></div>

            <!-- Step 2 -->
            <div style="display:flex;align-items:center;gap:8px;">
                <div style="width:40px;height:40px;border-radius:50%;background:#ff6b35;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px;">
                    2
                </div>
                <span style="font-weight:600;color:#0f172a;font-size:14px;">THANH TOÁN</span>
            </div>
        </div>
    </div>
</div>

<!-- ===== CONTENT ===== -->
<div class="container py-5" style="margin-bottom:120px;">
    <div class="row g-4">
        <!-- Left: Payment Methods -->
        <div class="col-12 col-lg-8">
            <form method="POST" id="paymentForm">
                <!-- Customer Summary Card -->
                <div style="background:#fff;border-radius:8px;padding:20px;margin-bottom:24px;box-shadow:0 2px 8px rgba(0,0,0,0.06);">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
                        <h5 style="font-size:14px;font-weight:800;color:#0f172a;margin:0;text-transform:uppercase;letter-spacing:0.5px;">
                            ✓ Thông tin khách hàng
                        </h5>
                        <a href="/Checkout/info" style="color:#0d6efd;text-decoration:none;font-size:12px;font-weight:600;">Chỉnh sửa</a>
                    </div>
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:16px;">
                        <div>
                            <span style="color:#64748b;font-size:12px;">Họ tên</span>
                            <p style="color:#0f172a;font-weight:600;margin:4px 0 0 0;"><?= htmlspecialchars($checkoutInfo['name']) ?></p>
                        </div>
                        <div>
                            <span style="color:#64748b;font-size:12px;">Số điện thoại</span>
                            <p style="color:#0f172a;font-weight:600;margin:4px 0 0 0;"><?= htmlspecialchars($checkoutInfo['phone']) ?></p>
                        </div>
                        <div>
                            <span style="color:#64748b;font-size:12px;">Email</span>
                            <p style="color:#0f172a;font-weight:600;margin:4px 0 0 0;"><?= htmlspecialchars($checkoutInfo['email']) ?></p>
                        </div>
                        <div>
                            <span style="color:#64748b;font-size:12px;">Phương thức nhận</span>
                            <p style="color:#0f172a;font-weight:600;margin:4px 0 0 0;">
                                <?= ($checkoutInfo['delivery'] === 'store') ? 'Nhận tại cửa hàng' : 'Giao hàng tận nơi' ?>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Payment Methods -->
                <div style="margin-bottom:24px;">
                    <h5 style="font-size:14px;font-weight:800;color:#0f172a;margin:0 0 16px 0;text-transform:uppercase;letter-spacing:0.5px;">
                        💳 Phương thức thanh toán
                    </h5>

                    <!-- Bank Transfer -->
                    <label style="display:block;padding:20px;border:2px solid #e2e8f0;border-radius:8px;margin-bottom:12px;cursor:pointer;transition:all 0.2s;" class="payment-option">
                        <input type="radio" name="payment_method" value="bank_transfer" style="accent-color:#ff6b35;margin-right:12px;width:18px;height:18px;" />
                        <div style="display:inline-block;vertical-align:top;">
                            <strong style="color:#0f172a;font-size:15px;">Chuyển khoản ngân hàng</strong>
                            <p style="color:#64748b;font-size:13px;margin:4px 0 0 0;">Chuyển tiền trực tiếp vào tài khoản ngân hàng của chúng tôi</p>
                        </div>
                    </label>

                    <!-- Credit Card -->
                    <label style="display:block;padding:20px;border:2px solid #e2e8f0;border-radius:8px;margin-bottom:12px;cursor:pointer;transition:all 0.2s;" class="payment-option">
                        <input type="radio" name="payment_method" value="credit_card" style="accent-color:#ff6b35;margin-right:12px;width:18px;height:18px;" />
                        <div style="display:inline-block;vertical-align:top;">
                            <strong style="color:#0f172a;font-size:15px;">Thẻ credit/debit</strong>
                            <p style="color:#64748b;font-size:13px;margin:4px 0 0 0;">Visa, MasterCard, JCB</p>
                        </div>
                    </label>

                    <!-- E-wallet -->
                    <label style="display:block;padding:20px;border:2px solid #e2e8f0;border-radius:8px;margin-bottom:12px;cursor:pointer;transition:all 0.2s;" class="payment-option">
                        <input type="radio" name="payment_method" value="ewallet" style="accent-color:#ff6b35;margin-right:12px;width:18px;height:18px;" />
                        <div style="display:inline-block;vertical-align:top;">
                            <strong style="color:#0f172a;font-size:15px;">Ví điện tử</strong>
                            <p style="color:#64748b;font-size:13px;margin:4px 0 0 0;">Momo, ZaloPay, ViettelPay</p>
                        </div>
                    </label>

                    <!-- COD -->
                    <label style="display:block;padding:20px;border:2px solid #e2e8f0;border-radius:8px;margin-bottom:12px;cursor:pointer;transition:all 0.2s;" class="payment-option">
                        <input type="radio" name="payment_method" value="cod" style="accent-color:#ff6b35;margin-right:12px;width:18px;height:18px;" />
                        <div style="display:inline-block;vertical-align:top;">
                            <strong style="color:#0f172a;font-size:15px;">Thanh toán khi nhận hàng (COD)</strong>
                            <p style="color:#64748b;font-size:13px;margin:4px 0 0 0;">Thanh toán tiền mặt khi nhân viên giao hàng</p>
                        </div>
                    </label>
                </div>

                <!-- Terms & Conditions -->
                <div style="background:#f8fafc;border-radius:8px;padding:16px;margin-bottom:24px;font-size:13px;color:#64748b;">
                    <input type="checkbox" id="termsCheckbox" style="accent-color:#ff6b35;margin-right:8px;" required />
                    <label for="termsCheckbox" style="cursor:pointer;">
                        Tôi đồng ý với <a href="#" style="color:#0d6efd;text-decoration:none;font-weight:600;">điều khoản & điều kiện</a> và <a href="#" style="color:#0d6efd;text-decoration:none;font-weight:600;">chính sách bảo mật</a>
                    </label>
                </div>

                <!-- Error Message -->
                <?php if (isset($_SESSION['payment_error'])): ?>
                <div style="padding:12px 16px;background:#ffe0db;border-left:4px solid #ff6b35;border-radius:6px;color:#ff6b35;font-size:13px;margin-bottom:20px;">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= $_SESSION['payment_error'] ?>
                </div>
                <?php unset($_SESSION['payment_error']); ?>
                <?php endif; ?>

                <!-- Submit Button -->
                <button type="submit" class="btn w-100" style="background:#ff6b35;color:#fff;border:none;border-radius:6px;padding:14px 24px;font-weight:700;font-size:15px;text-transform:uppercase;letter-spacing:0.5px;cursor:pointer;transition:all 0.2s;">
                    <i class="bi bi-lock-fill me-2"></i> Hoàn tất thanh toán
                </button>

                <a href="/Checkout/info" class="btn w-100 mt-3" style="background:transparent;color:#0d6efd;border:1.5px solid #0d6efd;border-radius:6px;padding:14px 24px;font-weight:700;text-decoration:none;text-align:center;display:block;transition:all 0.2s;font-size:15px;">
                    <i class="bi bi-arrow-left me-2"></i> Quay lại chỉnh sửa
                </a>
            </form>
        </div>

        <!-- Right: Order Summary -->
        <div class="col-12 col-lg-4">
            <div style="background:#fff;border-radius:8px;padding:24px;box-shadow:0 2px 8px rgba(0,0,0,0.06);position:sticky;top:220px;">
                <h5 style="font-size:14px;font-weight:800;color:#0f172a;margin:0 0 20px 0;">
                    Tóm tắt đơn hàng !!
                </h5>

                <!-- Items -->
                <div style="max-height:200px;overflow-y:auto;margin-bottom:20px;padding-bottom:20px;border-bottom:1px solid #e9ecef;">
                    <?php foreach ($cartData['items'] as $item): ?>
                    <div style="display:flex;justify-content:space-between;margin-bottom:12px;font-size:13px;padding:8px 0;border-bottom:1px solid #f1f5f9;">
                        <span style="color:#64748b;">
                            <strong><?= htmlspecialchars(substr($item->name, 0, 25)) ?></strong> x<?= $item->quantity ?>
                        </span>
                        <span style="color:#ff6b35;font-weight:700;">
                            <?= number_format($item->subtotal, 0, ',', '.') ?> ₫
                        </span>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Totals -->
                <div style="margin-bottom:16px;padding-bottom:16px;border-bottom:1px solid #e9ecef;">
                    <div style="display:flex;justify-content:space-between;margin-bottom:8px;font-size:13px;">
                        <span style="color:#64748b;">Tạm tính:</span>
                        <span style="color:#0f172a;font-weight:700;"><?= number_format($cartData['totalPrice'], 0, ',', '.') ?> ₫</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;margin-bottom:8px;font-size:13px;">
                        <span style="color:#64748b;">Vận chuyển:</span>
                        <span style="color:#10b981;font-weight:700;">Miễn phí</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:13px;">
                        <span style="color:#64748b;">Chiết khấu:</span>
                        <span style="color:#10b981;font-weight:700;">-0 ₫</span>
                    </div>
                </div>

                <!-- Final Total -->
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span style="color:#0f172a;font-weight:700;">Tổng thanh toán</span>
                    <span style="font-size:20px;font-weight:800;color:#ff6b35;">
                        <?= number_format($cartData['totalPrice'], 0, ',', '.') ?> ₫
                    </span>
                </div>

                <!-- Info Box -->
                <div style="background:#f8fafc;border-radius:6px;padding:12px;margin-top:20px;font-size:12px;color:#64748b;text-align:center;">
                    <i class="bi bi-shield-check" style="color:#10b981;margin-right:4px;"></i>
                    100% an toàn & bảo mật
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Payment option styling
document.querySelectorAll('.payment-option input[type="radio"]').forEach(radio => {
    radio.addEventListener('change', function() {
        document.querySelectorAll('.payment-option').forEach(label => {
            label.style.borderColor = '#e2e8f0';
            label.style.background = '#fff';
        });
        this.closest('.payment-option').style.borderColor = '#ff6b35';
        this.closest('.payment-option').style.background = '#fff8f6';
    });
});

// Form submission
document.getElementById('paymentForm').addEventListener('submit', function(e) {
    const paymentMethod = document.querySelector('input[name="payment_method"]:checked');
    const termsChecked = document.getElementById('termsCheckbox').checked;

    if (!paymentMethod) {
        e.preventDefault();
        alert('Vui lòng chọn phương thức thanh toán');
        return false;
    }

    if (!termsChecked) {
        e.preventDefault();
        alert('Vui lòng đồng ý với điều khoản và điều kiện');
        return false;
    }
});
</script>

<?php include BASE_PATH . '/app/views/shares/footer.php'; ?>
