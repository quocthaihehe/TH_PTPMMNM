<?php include BASE_PATH . '/app/views/shares/header.php'; ?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-9">
            <div class="d-flex align-items-center gap-3 mb-4">
                <a href="<?= BASE_URL ?>/Product" style="width:38px;height:38px;background:#f1f5f9;border-radius:10px;display:flex;align-items:center;justify-content:center;color:#64748b;text-decoration:none;">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <div>
                    <h2 style="font-size:1.4rem;font-weight:800;color:#0f172a;margin:0;">Chi tiết sản phẩm</h2>
                    <p style="color:#94a3b8;font-size:13px;margin:0;">ID: #<?= htmlspecialchars($product->id) ?></p>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="row g-0">
                    <!-- Image -->
                    <div class="col-md-5">
                        <div style="height:380px;background:#f8faff;display:flex;align-items:center;justify-content:center;position:relative;">
                            <?php 
                                $has_image = !empty($product->image);
                                $img_url = $has_image ? BASE_URL . '/uploads/' . htmlspecialchars(basename($product->image)) : '';
                            ?>
                            <?php if ($has_image): ?>
                                <img src="<?= $img_url ?>"
                                     style="width:100%;height:100%;object-fit:contain;padding:20px;" alt="Ảnh sản phẩm" onerror="this.onerror=null; this.parentElement.innerHTML='<div style=&quot;text-align:center;color:#cbd5e1;&quot;><i class=&quot;bi bi-image-alt&quot; style=&quot;font-size:64px;&quot;></i><p style=&quot;font-size:13px;margin-top:8px;&quot;>Không tải được ảnh</p></div>'" />
                            <?php else: ?>
                                <div style="text-align:center;color:#cbd5e1;">
                                    <i class="bi bi-image-alt" style="font-size:64px;"></i>
                                    <p style="font-size:13px;margin-top:8px;">Không có hình ảnh</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <!-- Info -->
                    <div class="col-md-7">
                        <div class="p-4 h-100 d-flex flex-column">
                            <?php if (!empty($product->category_name)): ?>
                            <span style="display:inline-block;background:#f0f4f8;color:#0d6efd;font-size:11px;font-weight:700;padding:4px 12px;border-radius:20px;margin-bottom:12px;letter-spacing:0.5px;">
                                <i class="bi bi-tag-fill me-1"></i><?= htmlspecialchars($product->category_name) ?>
                            </span>
                            <?php endif; ?>

                            <h3 style="font-size:1.4rem;font-weight:800;color:#0f172a;margin-bottom:8px;">
                                <?= htmlspecialchars($product->name) ?>
                            </h3>

                            <div style="font-size:2rem;font-weight:800;color:#ff6b35;margin-bottom:16px;">
                                <?= number_format($product->price, 0, ',', '.') ?>₫
                            </div>

                            <div style="background:#f8faff;border-radius:12px;padding:16px;margin-bottom:16px;">
                                <p style="font-size:13px;font-weight:600;color:#64748b;margin-bottom:6px;text-transform:uppercase;letter-spacing:0.5px;">Mô tả sản phẩm</p>
                                <p style="font-size:14px;color:#334155;line-height:1.7;margin:0;">
                                    <?= nl2br(htmlspecialchars($product->description ?? 'Chưa có mô tả.')) ?>
                                </p>
                            </div>

                            <!-- Quantity Control -->
                            <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px;background:#f1f5f9;border-radius:8px;padding:8px;width:fit-content;">
                                <button class="qty-decrease" style="background:transparent;border:none;color:#64748b;width:32px;height:32px;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:18px;padding:0;">−</button>
                                <input type="number" id="quantityInput" value="1" min="1" style="width:50px;text-align:center;border:1px solid #e2e8f0;border-radius:4px;padding:6px;font-weight:600;font-size:14px;" />
                                <button class="qty-increase" style="background:transparent;border:none;color:#64748b;width:32px;height:32px;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:18px;padding:0;">+</button>
                            </div>

                            <div class="mt-auto">
                                <div class="d-flex flex-wrap gap-2">
                                    <button onclick="addToCart(event, <?= $product->id ?>)" class="btn btn-primary d-flex align-items-center gap-2 px-4" style="padding-top:11px;padding-bottom:11px;border:none;cursor:pointer;">
                                        <i class="bi bi-cart-plus-fill"></i> Thêm vào giỏ
                                    </button>
                                    <a href="<?= BASE_URL ?>/Product/edit/<?= $product->id ?>" class="btn btn-outline-warning d-flex align-items-center gap-2 px-4">
                                        <i class="bi bi-pencil-fill"></i> Chỉnh sửa
                                    </a>
                                    <a href="<?= BASE_URL ?>/Product/delete/<?= $product->id ?>" class="btn btn-outline-danger d-flex align-items-center gap-2"
                                       onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">
                                        <i class="bi bi-trash-fill"></i> Xóa
                                    </a>
                                </div>
                            </div>  
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Quantity controls
document.querySelector('.qty-decrease').addEventListener('click', function() {
    const input = document.getElementById('quantityInput');
    input.value = Math.max(1, parseInt(input.value) - 1);
});

document.querySelector('.qty-increase').addEventListener('click', function() {
    const input = document.getElementById('quantityInput');
    input.value = parseInt(input.value) + 1;
});

// Add to cart
function addToCart(event, productId) {
    event.preventDefault();
    const quantity = parseInt(document.getElementById('quantityInput').value) || 1;
    const btn = event.target.closest('button');
    
    // Disable button and show loading state
    btn.disabled = true;
    btn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i> Đang thêm...';
    
    fetch(BASE_URL + '/Cart/add/' + productId, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'quantity=' + quantity
    })
    .then(res => {
        if (!res.ok) throw new Error('Network response was not ok: ' + res.status);
        return res.text();
    })
    .then(text => {
        console.log('Response:', text);
        const data = JSON.parse(text);
        
        if (data.success) {
            // Update cart badge
            const cartBadge = document.querySelector('.cart-badge');
            if (cartBadge) {
                cartBadge.textContent = data.cartCount;
                cartBadge.style.backgroundColor = '#ff6b35';
            }
            
            btn.innerHTML = '<i class="bi bi-check-lg me-2"></i> Đã thêm vào giỏ';
            btn.classList.add('btn-success');
            btn.classList.remove('btn-primary');
            if (typeof showToast === 'function') {
                showToast('Thêm sản phẩm vào giỏ hàng thành công!', true);
            } else {
                alert('Thêm sản phẩm vào giỏ hàng thành công!');
            }
            setTimeout(() => {
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-cart-plus-fill me-2"></i> Thêm vào giỏ';
                btn.classList.remove('btn-success');
                btn.classList.add('btn-primary');
            }, 2000);
        } else {
            if (typeof showToast === 'function') {
                showToast('Lỗi: ' + (data.message || 'Không thể thêm sản phẩm'), false);
            } else {
                alert('❌ Lỗi: ' + (data.message || 'Không thể thêm sản phẩm'));
            }
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-cart-plus-fill me-2"></i> Thêm vào giỏ';
        }
    })
    .catch(err => {
        console.error('Error:', err);
        if (typeof showToast === 'function') {
            showToast('Lỗi hệ thống: ' + err.message, false);
        } else {
            alert('❌ Lỗi: ' + err.message);
        }
    })
    .finally(() => {
        // Re-enable button
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-lightning-charge-fill me-2"></i>Thêm vào giỏ';
    });
}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include BASE_PATH . '/app/views/shares/footer.php'; ?>
