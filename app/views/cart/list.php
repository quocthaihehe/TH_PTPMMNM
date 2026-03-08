<?php include BASE_PATH . '/app/views/shares/header.php'; ?>

<!-- ===== PAGE HERO ===== -->
<div style="background:linear-gradient(135deg,#0f172a 0%,#1e3a5f 100%);padding:48px 0 36px;">
    <div class="container">
        <h1 style="font-size:2rem;font-weight:800;color:#fff;margin:0 0 8px 0;">
            Giỏ hàng của bạn
        </h1>
        <p style="font-size:15px;color:rgba(255,255,255,0.7);margin:0;">
            <?php echo count($cartData['items']); ?> sản phẩm
        </p>
    </div>
</div>

<!-- ===== CART CONTENT ===== -->
<div class="container py-5" style="margin-bottom:120px;">
    <?php if (empty($cartData['items'])): ?>
        <!-- Empty Cart -->
        <div style="text-align:center;padding:60px 20px;">
            <i class="bi bi-bag-x-fill" style="font-size:80px;color:#cbd5e1;display:block;margin-bottom:20px;"></i>
            <h3 style="font-size:24px;color:#0f172a;margin-bottom:10px;">Giỏ hàng trống</h3>
            <p style="color:#64748b;margin-bottom:24px;max-width:400px;margin-left:auto;margin-right:auto;">
                Bạn chưa thêm sản phẩm nào. Hãy khám phá những sản phẩm tuyệt vời của chúng tôi.
            </p>
            <a href="/Product" class="btn" style="background:#ff6b35;color:#fff;border:none;border-radius:6px;padding:12px 32px;font-weight:600;text-decoration:none;display:inline-block;">
                <i class="bi bi-shop me-2"></i> Tiếp tục mua sắm
            </a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <!-- Cart Items -->
            <div class="col-12 col-lg-8">
                <!-- Select All -->
                <div style="background:#fff;border-radius:8px;padding:16px 20px;margin-bottom:16px;display:flex;align-items:center;gap:12px;box-shadow:0 2px 8px rgba(0,0,0,0.06);">
                    <input type="checkbox" id="selectAllCheckbox" style="width:20px;height:20px;cursor:pointer;accent-color:#ff6b35;" checked />
                    <label for="selectAllCheckbox" style="cursor:pointer;font-weight:600;color:#0f172a;margin:0;flex:1;">
                        Chọn tất cả
                    </label>
                    <button onclick="clearCart()" style="background:transparent;border:1px solid #e2e8f0;color:#64748b;border-radius:6px;padding:6px 12px;font-size:13px;cursor:pointer;transition:all 0.2s;">
                        <i class="bi bi-trash3"></i> Xóa tất cả
                    </button>
                </div>

                <!-- Cart Items List -->
                <div id="cartItemsContainer">
                    <?php $index = 0; foreach ($cartData['items'] as $item): $index++; ?>
                    <div class="cart-item" data-product-id="<?= $item->id ?>" data-price="<?= $item->price ?>" style="background:#fff;border-radius:8px;padding:20px;margin-bottom:12px;display:flex;gap:16px;align-items:stretch;box-shadow:0 2px 8px rgba(0,0,0,0.06);transition:all 0.2s;">
                        <!-- Checkbox -->
                        <div style="display:flex;align-items:center;">
                            <input type="checkbox" class="cart-checkbox" data-product-id="<?= $item->id ?>" style="width:20px;height:20px;cursor:pointer;accent-color:#ff6b35;" checked />
                        </div>

                        <!-- Image -->
                        <div style="width:100px;height:100px;background:#f1f5f9;border-radius:6px;display:flex;align-items:center;justify-content:center;flex-shrink:0;overflow:hidden;">
                            <?php if (!empty($item->image)): ?>
                                <img src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars(basename($item->image)) ?>" alt="<?= htmlspecialchars($item->name) ?>" style="width:100%;height:100%;object-fit:contain;padding:4px;" onerror="this.style.display='none';this.parentElement.innerHTML='<i class=&quot;bi bi-image&quot; style=&quot;font-size:32px;color:#cbd5e1;&quot;></i>'" />
                            <?php else: ?>
                                <i class="bi bi-image" style="font-size:32px;color:#cbd5e1;"></i>
                            <?php endif; ?>
                        </div>

                        <!-- Product Info -->
                        <div style="flex:1;display:flex;flex-direction:column;justify-content:space-between;">
                            <div>
                                <h4 style="font-size:15px;font-weight:700;color:#0f172a;margin:0 0 6px 0;">
                                    <?= htmlspecialchars($item->name) ?>
                                </h4>
                                <p style="color:#64748b;font-size:13px;margin:0;line-height:1.5;">
                                    <?= htmlspecialchars(substr($item->description, 0, 60)) ?>...
                                </p>
                            </div>
                            <div style="display:flex;align-items:center;gap:8px;justify-content:space-between;">
                                <span style="font-size:16px;font-weight:800;color:#ff6b35;">
                                    <?= number_format($item->price, 0, ',', '.') ?> ₫
                                </span>
                            </div>
                        </div>

                        <!-- Quantity Controls -->
                        <div style="display:flex;align-items:center;gap:8px;background:#f1f5f9;border-radius:6px;padding:6px;flex-shrink:0;">
                            <button class="qty-btn qty-decrease" data-product-id="<?= $item->id ?>" style="background:transparent;border:none;color:#64748b;width:32px;height:32px;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:18px;padding:0;">−</button>
                            <input type="number" class="qty-input" data-product-id="<?= $item->id ?>" value="<?= $item->quantity ?>" min="1" style="width:50px;text-align:center;border:1px solid #e2e8f0;border-radius:4px;padding:6px;font-weight:600;font-size:14px;" />
                            <button class="qty-btn qty-increase" data-product-id="<?= $item->id ?>" style="background:transparent;border:none;color:#64748b;width:32px;height:32px;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:18px;padding:0;">+</button>
                        </div>

                        <!-- Subtotal -->
                        <div style="display:flex;flex-direction:column;align-items:flex-end;justify-content:space-between;width:120px;flex-shrink:0;">
                            <span style="font-size:13px;color:#64748b;">Thành tiền</span>
                            <span class="item-subtotal" style="font-size:18px;font-weight:800;color:#ff6b35;">
                                <?= number_format($item->subtotal, 0, ',', '.') ?> ₫
                            </span>
                        </div>

                        <!-- Delete Button -->
                        <div style="display:flex;align-items:center;">
                            <button class="btn-delete" data-product-id="<?= $item->id ?>" style="background:#ffe0db;color:#ff6b35;border:none;border-radius:6px;width:40px;height:40px;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all 0.2s;">
                                <i class="bi bi-trash3" style="font-size:18px;"></i>
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-12 col-lg-4">
                <div style="background:#fff;border-radius:8px;padding:24px;box-shadow:0 2px 8px rgba(0,0,0,0.06);position:sticky;top:120px;">
                    <h4 style="font-size:16px;font-weight:800;color:#0f172a;margin:0 0 20px 0;">
                        📋 Tóm tắt đơn hàng
                    </h4>

                    <!-- Summary Items (Preview) -->
                    <div style="max-height:200px;overflow-y:auto;margin-bottom:20px;padding-bottom:20px;border-bottom:1px solid #e9ecef;">
                        <?php foreach (array_slice($cartData['items'], 0, 3) as $item): ?>
                        <div class="summary-item" data-product-id="<?= $item->id ?>" style="display:flex;justify-content:space-between;margin-bottom:12px;font-size:13px;">
                            <span style="color:#64748b;">
                                <strong><?= htmlspecialchars(substr($item->name, 0, 20)) ?>...</strong> x<span class="summary-qty"><?= $item->quantity ?></span>
                            </span>
                            <span class="summary-subtotal" style="color:#0f172a;font-weight:600;">
                                <?= number_format($item->subtotal, 0, ',', '.') ?> ₫
                            </span>
                        </div>
                        <?php endforeach; ?>
                        <?php if (count($cartData['items']) > 3): ?>
                        <div style="font-size:13px;color:#94a3b8;text-align:center;padding:8px 0;">
                            +<?= count($cartData['items']) - 3 ?> sản phẩm khác
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Price Details -->
                    <div style="margin-bottom:20px;">
                        <div style="display:flex;justify-content:space-between;margin-bottom:12px;">
                            <span style="color:#64748b;font-size:14px;">Tạm tính:</span>
                            <span class="total-price" style="font-weight:700;color:#0f172a;">
                                <?= number_format($cartData['totalPrice'], 0, ',', '.') ?> ₫
                            </span>
                        </div>
                        <div style="display:flex;justify-content:space-between;margin-bottom:12px;">
                            <span style="color:#64748b;font-size:14px;">Phí vận chuyển:</span>
                            <span style="font-weight:700;color:#0f172a;">Miễn phí</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;margin-bottom:12px;">
                            <span style="color:#64748b;font-size:14px;">Chiết khấu:</span>
                            <span style="font-weight:700;color:#10b981;">-0 ₫</span>
                        </div>
                        <div style="padding-top:12px;border-top:2px solid #e9ecef;display:flex;justify-content:space-between;align-items:center;">
                            <span style="color:#0f172a;font-weight:700;">Tổng cộng:</span>
                            <span class="final-total" style="font-size:24px;font-weight:800;color:#ff6b35;">
                                <?= number_format($cartData['totalPrice'], 0, ',', '.') ?> ₫
                            </span>
                        </div>
                    </div>

                    <!-- Note -->
                    <div style="background:#f8fafc;border-radius:6px;padding:12px;margin-bottom:20px;font-size:12px;color:#64748b;">
                        <i class="bi bi-info-circle" style="margin-right:6px;"></i>
                        Tiếp tục và hoàn tất thanh toán
                    </div>

                    <!-- Checkout Button -->
                    <a href="<?= BASE_URL ?>/Checkout" class="btn w-100" style="background:#ff6b35;color:#fff;border:none;border-radius:6px;padding:14px 24px;font-weight:700;text-decoration:none;text-align:center;display:block;transition:all 0.2s;font-size:15px;text-transform:uppercase;letter-spacing:0.5px;">
                        <i class="bi bi-lightning-charge-fill me-2"></i> Mua ngay
                    </a>

                    <a href="<?= BASE_URL ?>/Product" class="btn w-100 mt-3" style="background:transparent;color:#0d6efd;border:1.5px solid #0d6efd;border-radius:6px;padding:14px 24px;font-weight:700;text-decoration:none;text-align:center;display:block;transition:all 0.2s;font-size:15px;">
                        <i class="bi bi-arrow-left me-2"></i> Tiếp tục mua sắm
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- ===== STICKY FOOTER (For empty cart button positioning) ===== -->
<?php if (!empty($cartData['items'])): ?>
<style>
    body {
        padding-bottom: 0;
    }
</style>
<?php endif; ?>

<script>
// Format number as Vietnamese currency
function formatCurrency(num) {
    return Math.floor(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") + ' ₫';
}

// Initialize totals on page load
document.addEventListener('DOMContentLoaded', function() {
    updateTotals();
});

// Select All Checkbox
document.getElementById('selectAllCheckbox').addEventListener('change', function() {
    const isChecked = this.checked;
    document.querySelectorAll('.cart-checkbox').forEach(checkbox => {
        checkbox.checked = isChecked;
    });
    updateTotals();
});

// Individual Checkbox Change
document.querySelectorAll('.cart-checkbox').forEach(checkbox => {
    checkbox.addEventListener('change', function() {
        const allChecked = Array.from(document.querySelectorAll('.cart-checkbox')).every(c => c.checked);
        document.getElementById('selectAllCheckbox').checked = allChecked;
        updateTotals();
    });
});

// Update Quantity on Server
function updateQuantityOnServer(productId, quantity) {
    fetch(BASE_URL + '/Cart/update', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'product_id=' + productId + '&quantity=' + quantity
    })
    .then(res => res.json())
    .then(data => {
        if (!data.success) {
            console.error('Lỗi cập nhật', data.message);
        } else {
            const cartBadge = document.querySelector('.cart-badge');
            if (cartBadge) {
                cartBadge.textContent = data.cartCount;
            }
        }
    })
    .catch(err => console.error('Lỗi AJAX update quantity:', err));
}

// Quantity Change
document.querySelectorAll('.qty-input').forEach(input => {
    input.addEventListener('change', function() {
        const productId = this.dataset.productId;
        const quantity = Math.max(1, parseInt(this.value) || 1);
        this.value = quantity;
        updateItemSubtotal(productId);
        updateTotals();
        updateQuantityOnServer(productId, quantity);
    });
});

// Quantity Buttons
document.querySelectorAll('.qty-decrease').forEach(btn => {
    btn.addEventListener('click', function() {
        const productId = this.dataset.productId;
        const input = document.querySelector(`.qty-input[data-product-id="${productId}"]`);
        const quantity = Math.max(1, parseInt(input.value) - 1);
        input.value = quantity;
        updateItemSubtotal(productId);
        updateTotals();
        updateQuantityOnServer(productId, quantity);
    });
});

document.querySelectorAll('.qty-increase').forEach(btn => {
    btn.addEventListener('click', function() {
        const productId = this.dataset.productId;
        const input = document.querySelector(`.qty-input[data-product-id="${productId}"]`);
        const quantity = parseInt(input.value) + 1;
        input.value = quantity;
        updateItemSubtotal(productId);
        updateTotals();
        updateQuantityOnServer(productId, quantity);
    });
});

// Delete Item
document.querySelectorAll('.btn-delete').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const productId = this.dataset.productId;
        console.log('Deleting product:', productId);
        
        const cartItem = document.querySelector(`.cart-item[data-product-id="${productId}"]`);
        if (!cartItem) {
            console.error('Cart item not found');
            return;
        }
        
        // AJAX remove
        fetch(BASE_URL + '/Cart/remove', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'product_id=' + productId
        })
        .then(res => {
            console.log('Response status:', res.status);
            if (!res.ok) throw new Error('Network response was not ok: ' + res.status);
            return res.text();
        })
        .then(text => {
            console.log('Response text:', text);
            const data = JSON.parse(text);
            
            if (data.success) {
                // Update cart badge
                const cartBadge = document.querySelector('.cart-badge');
                if (cartBadge) {
                    console.log('Updating badge from', cartBadge.textContent, 'to', data.cartCount);
                    cartBadge.textContent = data.cartCount;
                    cartBadge.style.backgroundColor = '#ff6b35';
                }
                
                // Animate remove
                cartItem.style.opacity = '0';
                cartItem.style.transform = 'translateX(-20px)';
                cartItem.style.transition = 'all 0.3s ease';
                
                setTimeout(() => {
                    cartItem.remove();
                    updateTotals();
                    
                    // Check if cart is empty
                    if (document.querySelectorAll('.cart-item').length === 0) {
                        console.log('Cart is empty, reloading...');
                        setTimeout(() => location.reload(), 300);
                    }
                }, 300);
            } else {
                alert('❌ Lỗi: ' + (data.message || 'Không thể xóa sản phẩm'));
            }
        })
        .catch(err => {
            console.error('Delete error:', err);
            alert('❌ Lỗi: ' + err.message);
        });
    });
});

// Update Item Subtotal
function updateItemSubtotal(productId) {
    const cartItem = document.querySelector(`.cart-item[data-product-id="${productId}"]`);
    const price = parseInt(cartItem.dataset.price);
    const quantity = parseInt(document.querySelector(`.qty-input[data-product-id="${productId}"]`).value) || 1;
    const subtotal = price * quantity;
    
    cartItem.querySelector('.item-subtotal').textContent = formatCurrency(subtotal);
    
    // Update summary subtotal if it exists
    const summaryItem = document.querySelector(`.summary-item[data-product-id="${productId}"]`);
    if (summaryItem) {
        summaryItem.querySelector('.summary-qty').textContent = quantity;
        summaryItem.querySelector('.summary-subtotal').textContent = formatCurrency(subtotal);
    }
}

// Update Totals - Only count checked items
function updateTotals() {
    let total = 0;
    let selectedCount = 0;
    
    document.querySelectorAll('.cart-item').forEach(item => {
        const checkbox = item.querySelector('.cart-checkbox');
        if (checkbox && checkbox.checked) {
            const productId = item.dataset.productId;
            const price = parseInt(item.dataset.price) || 0;
            const quantity = parseInt(document.querySelector(`.qty-input[data-product-id="${productId}"]`).value) || 1;
            total += price * quantity;
            selectedCount++;
        }
    });
    
    const totalPriceElement = document.querySelector('.total-price');
    const finalTotalElement = document.querySelector('.final-total');
    
    if (totalPriceElement) {
        totalPriceElement.textContent = formatCurrency(total);
    }
    if (finalTotalElement) {
        finalTotalElement.textContent = formatCurrency(total);
    }
}

// Clear Cart
function clearCart() {
    if (confirm('Bạn chắc chắn muốn xóa tất cả sản phẩm?')) {
        window.location.href = BASE_URL + '/Cart/clear';
    }
}
</script>

<style>
@keyframes fadeOut {
    from { opacity: 1; transform: translateX(0); }
    to { opacity: 0; transform: translateX(-20px); }
}
</style>

<?php include BASE_PATH . '/app/views/shares/footer.php'; ?>
