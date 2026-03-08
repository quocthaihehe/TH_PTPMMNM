<?php include BASE_PATH . '/app/views/shares/header.php'; ?>

<!-- ===== SUCCESS PAGE ===== -->
<div class="container py-5" style="text-align:center;min-height:80vh;display:flex;flex-direction:column;align-items:center;justify-content:center;">
    <!-- Success Icon -->
    <div style="width:100px;height:100px;background:linear-gradient(135deg,#10b981 0%,#059669 100%);border-radius:50%;display:flex;align-items:center;justify-content:center;margin-bottom:24px;box-shadow:0 8px 20px rgba(16,185,129,0.3);">
        <i class="bi bi-check-circle-fill" style="font-size:56px;color:#fff;"></i>
    </div>

    <!-- Title -->
    <h1 style="font-size:32px;font-weight:800;color:#0f172a;margin:0 0 12px 0;">
        Đặt hàng thành công!
    </h1>

    <!-- Message -->
    <p style="color:#64748b;font-size:16px;margin:0 0 32px 0;max-width:500px;line-height:1.6;">
        Cảm ơn bạn! Đơn hàng của bạn đã được xác nhận. Chúng tôi sẽ liên hệ sớm nhất có thể để xác nhận và giao hàng.
    </p>

    <!-- Order Details Card -->
    <div style="background:#fff;border-radius:8px;padding:32px;margin-bottom:32px;box-shadow:0 2px 8px rgba(0,0,0,0.06);max-width:500px;width:100%;">
        <!-- Order ID -->
        <div style="display:flex;justify-content:space-between;align-items:center;padding:16px 0;border-bottom:1px solid #e9ecef;">
            <span style="color:#64748b;font-size:14px;">Mã đơn hàng:</span>
            <span style="font-weight:700;color:#0f172a;font-size:16px;"><?= htmlspecialchars($order['id']) ?></span>
        </div>

        <!-- Date -->
        <div style="display:flex;justify-content:space-between;align-items:center;padding:16px 0;border-bottom:1px solid #e9ecef;">
            <span style="color:#64748b;font-size:14px;">Ngày đặt:</span>
            <span style="font-weight:700;color:#0f172a;">
                <?php 
                $date = new DateTime($order['createdAt']);
                echo $date->format('d/m/Y H:i');
                ?>
            </span>
        </div>

        <!-- Customer Name -->
        <div style="display:flex;justify-content:space-between;align-items:center;padding:16px 0;border-bottom:1px solid #e9ecef;">
            <span style="color:#64748b;font-size:14px;">Khách hàng:</span>
            <span style="font-weight:700;color:#0f172a;"><?= htmlspecialchars($order['customer']['name']) ?></span>
        </div>

        <!-- Phone -->
        <div style="display:flex;justify-content:space-between;align-items:center;padding:16px 0;border-bottom:1px solid #e9ecef;">
            <span style="color:#64748b;font-size:14px;">Số điện thoại:</span>
            <span style="font-weight:700;color:#0f172a;"><?= htmlspecialchars($order['customer']['phone']) ?></span>
        </div>

        <!-- Total Amount -->
        <div style="display:flex;justify-content:space-between;align-items:center;padding:16px 0;padding-top:16px;border-bottom:2px solid #e9ecef;">
            <span style="color:#64748b;font-size:14px;">Tổng tiền:</span>
            <span style="font-size:20px;font-weight:800;color:#ff6b35;">
                <?= number_format($order['totalPrice'], 0, ',', '.') ?> ₫
            </span>
        </div>

        <!-- Payment Method -->
        <div style="display:flex;justify-content:space-between;align-items:center;padding:16px 0;">
            <span style="color:#64748b;font-size:14px;">Phương thức thanh toán:</span>
            <span style="font-weight:700;color:#0f172a;">
                <?php
                $methods = [
                    'bank_transfer' => 'Chuyển khoản ngân hàng',
                    'credit_card' => 'Thẻ credit/debit',
                    'ewallet' => 'Ví điện tử',
                    'cod' => 'Thanh toán khi nhận hàng'
                ];
                echo $methods[$order['paymentMethod']] ?? 'Không xác định';
                ?>
            </span>
        </div>
    </div>

    <!-- Items List -->
    <div style="background:#fff;border-radius:8px;padding:24px;margin-bottom:32px;box-shadow:0 2px 8px rgba(0,0,0,0.06);max-width:500px;width:100%;text-align:left;">
        <h5 style="font-size:14px;font-weight:800;color:#0f172a;margin:0 0 16px 0;">
            📦 Sản phẩm đã đặt
        </h5>
        <?php foreach ($order['items'] as $item): ?>
        <div style="display:flex;justify-content:space-between;align-items:center;padding:12px 0;border-bottom:1px solid #f1f5f9;">
            <div>
                <strong style="color:#0f172a;font-size:14px;"><?= htmlspecialchars($item->name) ?></strong>
                <p style="color:#64748b;font-size:12px;margin:2px 0 0 0;">Số lượng: <?= $item->quantity ?></p>
            </div>
            <span style="font-weight:700;color:#ff6b35;">
                <?= number_format($item->subtotal, 0, ',', '.') ?> ₫
            </span>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Action Buttons -->
    <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
        <a href="/Product" class="btn" style="background:#0d6efd;color:#fff;border:none;border-radius:6px;padding:12px 32px;font-weight:700;text-decoration:none;transition:all 0.2s;">
            <i class="bi bi-shop me-2"></i> Tiếp tục mua sắm
        </a>
        <a href="/Home" class="btn" style="background:transparent;color:#0d6efd;border:1.5px solid #0d6efd;border-radius:6px;padding:12px 32px;font-weight:700;text-decoration:none;transition:all 0.2s;">
            <i class="bi bi-house-door-fill me-2"></i> Về trang chủ
        </a>
    </div>

    <!-- Info Box -->
    <div style="margin-top:48px;padding:20px;background:#f0f4f8;border-radius:8px;max-width:500px;text-align:left;">
        <h6 style="color:#0d6efd;font-weight:700;margin:0 0 12px 0;">
            <i class="bi bi-info-circle-fill me-2"></i> Tiếp theo
        </h6>
        <ul style="color:#64748b;font-size:13px;padding-left:20px;margin:0;">
            <li style="margin-bottom:8px;">Chúng tôi sẽ gửi email xác nhận đơn hàng đến <strong><?= htmlspecialchars($order['customer']['email']) ?></strong></li>
            <li style="margin-bottom:8px;">Kiểm tra SMS trên số điện thoại <strong><?= htmlspecialchars($order['customer']['phone']) ?></strong> để cập nhật tình trạng</li>
            <li>Liên hệ <strong>0283634567</strong> nếu có bất kỳ câu hỏi nào</li>
        </ul>
    </div>
</div>

<?php include BASE_PATH . '/app/views/shares/footer.php'; ?>
