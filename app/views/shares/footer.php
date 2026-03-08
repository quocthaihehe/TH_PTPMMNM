</div>
<!-- ===== FOOTER ===== -->
<footer style="background-color: #0f172a; color: #cbd5e1; padding: 70px 0 30px; border-top: 1px solid #1e293b; font-family: 'Inter', system-ui, -apple-system, sans-serif; position: relative; overflow: hidden;">
    <!-- Decorative glow -->
    <div style="position: absolute; top: -100px; right: -100px; width: 300px; height: 300px; background: radial-gradient(circle, rgba(255,107,53,0.1) 0%, rgba(15,23,42,0) 70%); border-radius: 50%; pointer-events: none;"></div>

    <div class="container" style="position: relative; z-index: 1;">
        <div class="row g-5">
            <!-- Brand & Contact -->
            <div class="col-lg-4 col-md-6">
                <a href="<?= BASE_URL ?>/" style="display:inline-flex; align-items:center; gap:8px; text-decoration:none; margin-bottom:24px;">
                    <i class="bi bi-lightning-charge-fill" style="font-size: 28px; color: #ff6b35;"></i>
                    <span style="font-size: 26px; font-weight: 800; color: #fff; letter-spacing: -0.5px;">Tech<span style="color: #ff6b35;">Zone</span></span>
                </a>
                <p style="font-size: 14.5px; line-height: 1.7; color: #94a3b8; margin-bottom: 28px; max-width: 90%;">Hệ thống bán lẻ thiết bị điện tử, laptop, smartphone và phụ kiện công nghệ chính hãng hàng đầu. Khẳng định chất lượng qua từng sản phẩm.</p>
                <div style="display:flex; flex-direction:column; gap:16px;">
                    <div style="display:flex; align-items:flex-start; gap:14px;">
                        <div style="width:36px; height:36px; background:rgba(255,107,53,0.1); border-radius:50%; display:flex; justify-content:center; align-items:center; flex-shrink:0;">
                            <i class="bi bi-geo-alt-fill" style="color:#ff6b35; font-size:16px;"></i>
                        </div>
                        <span style="font-size:14px; color:#cbd5e1; line-height:1.5; margin-top: 8px;">182 Lã Xuân Oai, P. Tân Nhơn Phú A,<br>Thủ Đức, TP. Hồ Chí Minh</span>
                    </div>
                    <div style="display:flex; align-items:center; gap:14px;">
                        <div style="width:36px; height:36px; background:rgba(255,107,53,0.1); border-radius:50%; display:flex; justify-content:center; align-items:center; flex-shrink:0;">
                            <i class="bi bi-telephone-fill" style="color:#ff6b35; font-size:16px;"></i>
                        </div>
                        <span style="font-size:15px; color:#fff; font-weight:700;">0328 971 074</span>
                    </div>
                    <div style="display:flex; align-items:center; gap:14px;">
                        <div style="width:36px; height:36px; background:rgba(255,107,53,0.1); border-radius:50%; display:flex; justify-content:center; align-items:center; flex-shrink:0;">
                            <i class="bi bi-envelope-fill" style="color:#ff6b35; font-size:16px;"></i>
                        </div>
                        <span style="font-size:14.5px; color:#cbd5e1;">hoquocthai2000dmx@gmail.com</span>
                    </div>
                </div>
            </div>

            <!-- Categories -->
            <div class="col-lg-2 col-md-6 offset-lg-1">
                <h5 style="color: #fff; font-size: 16px; font-weight: 700; margin-bottom: 24px; text-transform:uppercase; letter-spacing:1px;">Danh mục</h5>
                <ul style="list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:14px;">
                    <li><a href="<?= BASE_URL ?>/Product?category=Điện thoại" style="color:#94a3b8; text-decoration:none; font-size:14.5px; transition:color 0.2s; display:inline-block;" onmouseover="this.style.color='#ff6b35'; this.style.transform='translateX(4px)';" onmouseout="this.style.color='#94a3b8'; this.style.transform='translateX(0)';">Điện thoại di động</a></li>
                    <li><a href="<?= BASE_URL ?>/Product?category=Laptop" style="color:#94a3b8; text-decoration:none; font-size:14.5px; transition:color 0.2s; display:inline-block;" onmouseover="this.style.color='#ff6b35'; this.style.transform='translateX(4px)';" onmouseout="this.style.color='#94a3b8'; this.style.transform='translateX(0)';">Máy tính xách tay</a></li>
                    <li><a href="<?= BASE_URL ?>/Product?category=Tablet" style="color:#94a3b8; text-decoration:none; font-size:14.5px; transition:color 0.2s; display:inline-block;" onmouseover="this.style.color='#ff6b35'; this.style.transform='translateX(4px)';" onmouseout="this.style.color='#94a3b8'; this.style.transform='translateX(0)';">Máy tính bảng</a></li>
                    <li><a href="<?= BASE_URL ?>/Product?category=Âm thanh" style="color:#94a3b8; text-decoration:none; font-size:14.5px; transition:color 0.2s; display:inline-block;" onmouseover="this.style.color='#ff6b35'; this.style.transform='translateX(4px)';" onmouseout="this.style.color='#94a3b8'; this.style.transform='translateX(0)';">Tai nghe - Âm thanh</a></li>
                    <li><a href="<?= BASE_URL ?>/Product?category=Đồng hồ" style="color:#94a3b8; text-decoration:none; font-size:14.5px; transition:color 0.2s; display:inline-block;" onmouseover="this.style.color='#ff6b35'; this.style.transform='translateX(4px)';" onmouseout="this.style.color='#94a3b8'; this.style.transform='translateX(0)';">Đồng hồ thông minh</a></li>
                    <li><a href="<?= BASE_URL ?>/Product?category=Phụ kiện" style="color:#94a3b8; text-decoration:none; font-size:14.5px; transition:color 0.2s; display:inline-block;" onmouseover="this.style.color='#ff6b35'; this.style.transform='translateX(4px)';" onmouseout="this.style.color='#94a3b8'; this.style.transform='translateX(0)';">Phụ kiện công nghệ</a></li>
                </ul>
            </div>

            <!-- Customer Policy -->
            <div class="col-lg-2 col-md-6">
                <h5 style="color: #fff; font-size: 16px; font-weight: 700; margin-bottom: 24px; text-transform:uppercase; letter-spacing:1px;">Chính sách</h5>
                <ul style="list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:14px;">
                    <li><a href="#" style="color:#94a3b8; text-decoration:none; font-size:14.5px; transition:color 0.2s; display:inline-block;" onmouseover="this.style.color='#ff6b35'" onmouseout="this.style.color='#94a3b8'">Chính sách giao hàng</a></li>
                    <li><a href="#" style="color:#94a3b8; text-decoration:none; font-size:14.5px; transition:color 0.2s; display:inline-block;" onmouseover="this.style.color='#ff6b35'" onmouseout="this.style.color='#94a3b8'">Chính sách bảo hành</a></li>
                    <li><a href="#" style="color:#94a3b8; text-decoration:none; font-size:14.5px; transition:color 0.2s; display:inline-block;" onmouseover="this.style.color='#ff6b35'" onmouseout="this.style.color='#94a3b8'">Chính sách đổi trả</a></li>
                    <li><a href="#" style="color:#94a3b8; text-decoration:none; font-size:14.5px; transition:color 0.2s; display:inline-block;" onmouseover="this.style.color='#ff6b35'" onmouseout="this.style.color='#94a3b8'">Bảo mật thông tin</a></li>
                    <li><a href="#" style="color:#94a3b8; text-decoration:none; font-size:14.5px; transition:color 0.2s; display:inline-block;" onmouseover="this.style.color='#ff6b35'" onmouseout="this.style.color='#94a3b8'">Hướng dẫn mua hàng</a></li>
                </ul>
            </div>

            <!-- Socials & Payment -->
            <div class="col-lg-3 col-md-6">
                <h5 style="color: #fff; font-size: 16px; font-weight: 700; margin-bottom: 24px; text-transform:uppercase; letter-spacing:1px;">Kết nối</h5>
                <div style="display:flex; gap:12px; margin-bottom: 35px;">
                    <a href="https://facebook.com" target="_blank" style="width:42px; height:42px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:50%; display:flex; align-items:center; justify-content:center; color:#fff; text-decoration:none; font-size:18px; transition:all 0.3s;" onmouseover="this.style.background='#1877f2'; this.style.borderColor='#1877f2'; this.style.transform='translateY(-4px)';" onmouseout="this.style.background='rgba(255,255,255,0.05)'; this.style.borderColor='rgba(255,255,255,0.1)'; this.style.transform='';"><i class="bi bi-facebook"></i></a>
                    <a href="https://instagram.com" target="_blank" style="width:42px; height:42px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:50%; display:flex; align-items:center; justify-content:center; color:#fff; text-decoration:none; font-size:18px; transition:all 0.3s;" onmouseover="this.style.background='linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%)'; this.style.borderColor='transparent'; this.style.transform='translateY(-4px)';" onmouseout="this.style.background='rgba(255,255,255,0.05)'; this.style.borderColor='rgba(255,255,255,0.1)'; this.style.transform='';"><i class="bi bi-instagram"></i></a>
                    <a href="https://tiktok.com" target="_blank" style="width:42px; height:42px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:50%; display:flex; align-items:center; justify-content:center; color:#fff; text-decoration:none; font-size:18px; transition:all 0.3s;" onmouseover="this.style.background='#ff0050'; this.style.borderColor='#ff0050'; this.style.transform='translateY(-4px)';" onmouseout="this.style.background='rgba(255,255,255,0.05)'; this.style.borderColor='rgba(255,255,255,0.1)'; this.style.transform='';"><i class="bi bi-tiktok"></i></a>
                    <a href="https://youtube.com" target="_blank" style="width:42px; height:42px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); border-radius:50%; display:flex; align-items:center; justify-content:center; color:#fff; text-decoration:none; font-size:18px; transition:all 0.3s;" onmouseover="this.style.background='#ff0000'; this.style.borderColor='#ff0000'; this.style.transform='translateY(-4px)';" onmouseout="this.style.background='rgba(255,255,255,0.05)'; this.style.borderColor='rgba(255,255,255,0.1)'; this.style.transform='';"><i class="bi bi-youtube"></i></a>
                </div>
                
                <h5 style="color: #fff; font-size: 16px; font-weight: 700; margin-bottom: 20px; text-transform:uppercase; letter-spacing:1px;">Thanh toán an toàn</h5>
                <div style="display:flex; flex-wrap:wrap; gap:12px;">
                    <div style="background:#fff; border-radius:6px; padding:8px 14px; display:inline-flex; align-items:center;"><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/2a/Mastercard-logo.svg/1280px-Mastercard-logo.svg.png" height="18" alt="Mastercard"></div>
                    <div style="background:#fff; border-radius:6px; padding:8px 14px; display:inline-flex; align-items:center;"><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/5e/Visa_Inc._logo.svg/2560px-Visa_Inc._logo.svg.png" height="18" alt="Visa"></div>
                    <div style="background:#fff; border-radius:6px; padding:8px 14px; display:inline-flex; align-items:center;"><img src="https://upload.wikimedia.org/wikipedia/vi/f/fe/MoMo_Logo.png" height="18" alt="Momo"></div>
                </div>
            </div>
        </div>

        <div style="border-top: 1px solid rgba(255,255,255,0.08); margin-top: 50px; padding-top: 25px; display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:16px;">
            <p style="margin:0; font-size:14px; color:#64748b;">
                &copy; <?= date('Y') ?> TechZone. Bản quyền thuộc về Hồ Quốc Thái. Hệ thống Demo Website E-Commerce.
            </p>
            <div style="display:flex; gap:16px; font-size:14px;">
                <a href="#" style="color:#64748b; text-decoration:none; transition:color 0.2s;" onmouseover="this.style.color='#cbd5e1'" onmouseout="this.style.color='#64748b'">Điều khoản</a>
                <span style="color:#334155;">|</span>
                <a href="#" style="color:#64748b; text-decoration:none; transition:color 0.2s;" onmouseover="this.style.color='#cbd5e1'" onmouseout="this.style.color='#64748b'">Bảo mật</a>
            </div>
        </div>
    </div>
</footer>
<!-- TOAST NOTIFICATION -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1055;">
    <div id="appToast" class="toast align-items-center text-white border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body" id="appToastBody" style="font-weight: 500;"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Toast utility
function showToast(message, isSuccess = true) {
    const toastEl = document.getElementById('appToast');
    const toastBody = document.getElementById('appToastBody');
    if (toastEl && toastBody && typeof bootstrap !== 'undefined') {
        toastBody.innerHTML = isSuccess ? `<i class="bi bi-check-circle-fill me-2"></i> ${message}` : `<i class="bi bi-x-circle-fill me-2"></i> ${message}`;
        toastEl.className = `toast align-items-center text-white border-0 ${isSuccess ? 'bg-success' : 'bg-danger'}`;
        const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
        toast.show();
    } else {
        alert(message);
    }
}

// Add to cart from homepage
function addToCartFromHome(event, btn) {
    event.preventDefault();
    
    const productId = btn.getAttribute('data-product-id');
    const quantity = 1;
    
    // Disable button and show loading state
    btn.disabled = true;
    const originalHTML = btn.innerHTML;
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
        const data = JSON.parse(text);
        
        if (data.success) {
            const cartBadge = document.querySelector('.cart-badge');
            if (cartBadge) {
                cartBadge.textContent = data.cartCount;
                cartBadge.style.backgroundColor = '#ff6b35';
            }
            
            btn.innerHTML = '<i class="bi bi-check-lg me-2"></i> Đã thêm';
            btn.classList.add('btn-success');
            btn.classList.remove('btn-primary');
            showToast('Thêm sản phẩm vào giỏ hàng thành công!', true);
            setTimeout(() => {
                btn.disabled = false;
                btn.innerHTML = originalHTML;
                btn.classList.remove('btn-success');
                btn.classList.add('btn-primary');
            }, 2000);
        } else {
            showToast('Lỗi: ' + (data.message || 'Không thể thêm sản phẩm'), false);
            btn.disabled = false;
            btn.innerHTML = originalHTML;
        }
    })
    .catch(err => {
        console.error('Error:', err);
        showToast('Lỗi hệ thống: ' + err.message, false);
        btn.disabled = false;
        btn.innerHTML = originalHTML;
    });
}
</script>

</body>
</html>