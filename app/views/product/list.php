<?php include BASE_PATH . '/app/views/shares/header.php'; ?>

<!-- ===== PAGE HERO MINI ===== -->
<div style="background:linear-gradient(135deg,#0f172a 0%,#1e3a5f 100%);padding:36px 0 28px;">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 style="font-size:1.8rem;font-weight:800;color:#fff;margin:0;">
                    Tất cả sản phẩm
                    <span style="font-size:1rem;font-weight:400;color:rgba(255,255,255,0.5);margin-left:10px;">
                        (<?= count($products) ?> sản phẩm)
                    </span>
                </h1>
            </div>
            <a href="<?= BASE_URL ?>/Product/add" class="btn d-flex align-items-center gap-2"
               style="background:#ff6b35;color:#fff;border:none;padding:10px 22px;border-radius:10px;font-weight:600;font-size:14px;">
                <i class="bi bi-plus-circle-fill"></i> Thêm sản phẩm
            </a>
        </div>
    </div>
</div>

<!-- ===== FILTER & SORT BAR ===== -->
<div style="background:#fff;border-bottom:1px solid #e9ecef;position:sticky;top:105px;z-index:100;box-shadow:0 2px 10px rgba(0,0,0,0.05);">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 py-2">
            <!-- Filter pills -->
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.5px;">Lọc:</span>
                <button class="btn btn-sm category-filter" data-category="" style="background:#0f172a;color:#fff;border:none;border-radius:6px;padding:6px 14px;font-size:12px;font-weight:600;">Tất cả</button>
                <?php if (!empty($categories)): ?>
                    <?php foreach ($categories as $cat): ?>
                    <button class="btn btn-sm category-filter" data-category="<?= htmlspecialchars($cat->name) ?>" style="background:#f1f5f9;color:#64748b;border:none;border-radius:6px;padding:6px 14px;font-size:12px;font-weight:500;"><?= htmlspecialchars($cat->name) ?></button>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <!-- Sort + view toggle -->
            <div class="d-flex align-items-center gap-2">
                <select id="sortSelect" class="form-select form-select-sm" style="font-size:12px;border-radius:6px;min-width:160px;border-color:#e2e8f0;border-width:1px;">
                    <option value="newest">Sắp xếp: Mới nhất</option>
                    <option value="price-asc">Giá tăng dần</option>
                    <option value="price-desc">Giá giảm dần</option>
                    <option value="name-asc">Tên A-Z</option>
                </select>
                <div class="d-flex gap-1">
                    <button class="btn btn-sm" id="gridViewBtn" title="Dạng lưới"
                            style="background:#0f172a;color:#fff;border:none;width:36px;height:36px;border-radius:6px;display:flex;align-items:center;justify-content:center;padding:0;">
                        <i class="bi bi-grid-3x3-gap-fill" style="font-size:14px;"></i>
                    </button>
                    <button class="btn btn-sm" id="listViewBtn" title="Dạng danh sách"
                            style="background:#f1f5f9;color:#64748b;border:none;width:36px;height:36px;border-radius:6px;display:flex;align-items:center;justify-content:center;padding:0;">
                        <i class="bi bi-list-ul" style="font-size:14px;"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===== PRODUCT GRID ===== -->
<div class="container py-4">
    <?php if (empty($products)): ?>
    <div class="text-center py-5 my-4">
        <div style="width:110px;height:110px;background:#f0f4f8;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
            <i class="bi bi-box-seam" style="font-size:52px;color:#cbd5e1;"></i>
        </div>
        <h5 style="color:#64748b;font-weight:700;">Chưa có sản phẩm nào</h5>
        <p style="color:#94a3b8;font-size:14px;">Hãy thêm sản phẩm đầu tiên cho cửa hàng!</p>
        <a href="<?= BASE_URL ?>/Product/add" class="btn mt-2" style="background:#ff6b35;color:#fff;padding:10px 28px;border-radius:10px;font-weight:600;">
            <i class="bi bi-plus-lg me-2"></i>Thêm sản phẩm
        </a>
    </div>
    <?php else: ?>

    <!-- Grid view -->
    <div id="gridView" class="row g-3 g-md-4">
        <?php foreach ($products as $i => $product): ?>
        <div class="col-6 col-md-4 col-lg-3" data-original-index="<?= $i ?>" data-price="<?= (int)$product->price ?>" data-name="<?= htmlspecialchars($product->name, ENT_QUOTES) ?>">
            <div class="product-card card">
                <div class="product-img-wrapper">
                    <?php 
                        $has_image = !empty($product->image);
                        $img_url = $has_image ? BASE_URL . '/uploads/' . htmlspecialchars(basename($product->image)) : '';
                    ?>
                    <?php if ($has_image): ?>
                        <img src="<?= $img_url ?>" alt="<?= htmlspecialchars($product->name) ?>" 
                             onerror="this.onerror=null; this.src='data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 400 300%22><rect fill=%22%23f1f5f9%22 width=%22400%22 height=%22300%22/></svg>'" />
                    <?php else: ?>
                        <i class="bi bi-image-alt" style="font-size:28px;color:#e2e8f0;"></i>
                        <div class="placeholder-img">
                            <i class="bi bi-image-alt"></i>
                            <span>Không có ảnh</span>
                        </div>
                    <?php endif; ?>
                    <span class="product-badge">HOT</span>
                    <div class="product-overlay">
                        <a href="<?= BASE_URL ?>/Product/show/<?= $product->id ?>" class="overlay-btn" title="Xem chi tiết"><i class="bi bi-eye"></i></a>
                        <a href="<?= BASE_URL ?>/Product/edit/<?= $product->id ?>" class="overlay-btn" title="Chỉnh sửa"><i class="bi bi-pencil"></i></a>
                         <a href="<?= BASE_URL ?>/Product/delete/<?= $product->id ?>" class="overlay-btn" title="Xóa"
                           onclick="return confirm('Xóa sản phẩm này?')" style="color:#dc3545;"><i class="bi bi-trash"></i></a>
                    </div>
                </div>
                <div class="card-body-custom">
                    <div class="product-category-tag"><i class="bi bi-tag me-1"></i><?= !empty($product->category_name) ? htmlspecialchars($product->category_name) : 'Chưa phân loại' ?></div>
                    <h5 class="product-name"><?= htmlspecialchars($product->name) ?></h5>
                    <p class="product-desc"><?= htmlspecialchars($product->description ?? '') ?></p>
                    <div class="product-price"><?= number_format($product->price, 0, ',', '.') ?>đ</div>
                    <div class="d-flex gap-2">
                        <a href="<?= BASE_URL ?>/Product/show/<?= $product->id ?>" class="btn-view flex-shrink-0" style="flex:0 0 38px;padding:8px 0;">
                            <i class="bi bi-eye"></i>
                        </a>
                        <button class="btn-cart" data-product-id="<?= $product->id ?>" style="background:linear-gradient(135deg,#0d6efd,#0d6efd);border:none;color:#fff;cursor:pointer;border-radius:6px;font-weight:600;font-size:13px;padding:8px 14px;width:100%;transition:all 0.2s;display:flex;align-items:center;justify-content:center;gap:6px;"><i class="bi bi-cart-plus-fill"></i> <span class="d-none d-sm-inline">Thêm giỏ</span></button>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- List view -->
    <div id="listView" class="d-none">
        <?php foreach ($products as $i => $product): ?>
        <div class="card border-0 shadow-sm mb-3 overflow-hidden" data-original-index="<?= $i ?>" data-price="<?= (int)$product->price ?>" data-name="<?= htmlspecialchars($product->name, ENT_QUOTES) ?>" style="border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.05);transition:all 0.3s;"
             onmouseover="this.style.boxShadow='0 6px 16px rgba(0,0,0,0.1)';this.style.transform='translateY(-2px)'"
             onmouseout="this.style.boxShadow='0 2px 8px rgba(0,0,0,0.05)';this.style.transform=''">
            <div class="row g-0 align-items-center">
                <div class="col-2 col-md-2">
                    <div style="height:90px;background:#f8faff;display:flex;align-items:center;justify-content:center;overflow:hidden;">
                        <?php 
                            $has_image = !empty($product->image);
                            $img_url = $has_image ? BASE_URL . '/uploads/' . htmlspecialchars(basename($product->image)) : '';
                        ?>
                        <?php if ($has_image): ?>
                            <img src="<?= $img_url ?>" style="width:100%;height:100%;object-fit:contain;padding:6px;" 
                                 onerror="this.onerror=null; this.src='data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 400 300%22><rect fill=%22%23f1f5f9%22 width=%22400%22 height=%22300%22/></svg>'" />
                        <?php else: ?>
                            <i class="bi bi-image-alt" style="font-size:28px;color:#e2e8f0;"></i>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-10 col-md-10">
                    <div class="d-flex justify-content-between align-items-center px-3 py-2">
                        <div style="flex:1;min-width:0;">
                            <span style="font-size:11px;color:#94a3b8;text-transform:uppercase;font-weight:700;letter-spacing:0.5px;"><?= !empty($product->category_name) ? htmlspecialchars($product->category_name) : 'Chưa phân loại' ?></span>
                            <h6 style="font-size:13px;font-weight:700;color:#1e293b;margin:3px 0 2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= htmlspecialchars($product->name) ?></h6>
                            <p style="font-size:11px;color:#94a3b8;margin:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:400px;"><?= htmlspecialchars($product->description ?? '') ?></p>
                        </div>
                        <div class="d-flex align-items-center gap-3 ms-3 flex-shrink-0">
                            <span style="font-size:15px;font-weight:800;color:#ff6b35;"><?= number_format($product->price, 0, ',', '.') ?>đ</span>
                            <div class="d-flex gap-1">
                                <a href="<?= BASE_URL ?>/Product/show/<?= $product->id ?>" class="btn btn-sm" title="Xem" style="background:#f0f4f8;color:#0d6efd;border:none;border-radius:6px;width:32px;height:32px;padding:0;display:flex;align-items:center;justify-content:center;"><i class="bi bi-eye" style="font-size:14px;"></i></a>
                                <button class="btn btn-sm btn-cart-sm" data-product-id="<?= $product->id ?>" title="Thêm vào giỏ" style="background:#f0f4f8;color:#0d6efd;border:none;border-radius:6px;width:32px;height:32px;padding:0;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all 0.2s;"><i class="bi bi-cart-plus" style="font-size:14px;"></i></button>
                                <a href="<?= BASE_URL ?>/Product/edit/<?= $product->id ?>" class="btn btn-sm" title="Sửa" style="background:#f0f4f8;color:#f59e0b;border:none;border-radius:6px;width:32px;height:32px;padding:0;display:flex;align-items:center;justify-content:center;"><i class="bi bi-pencil" style="font-size:14px;"></i></a>
                                <a href="<?= BASE_URL ?>/Product/delete/<?= $product->id ?>" class="btn btn-sm" title="Xóa" style="background:#f0f4f8;color:#ff6b35;border:none;border-radius:6px;width:32px;height:32px;padding:0;display:flex;align-items:center;justify-content:center;"
                                   onclick="return confirm('Xóa sản phẩm này?')"><i class="bi bi-trash" style="font-size:14px;"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <?php endif; ?>
</div>

<script>
// Category Filter
document.querySelectorAll('.category-filter').forEach(btn => {
    btn.addEventListener('click', function() {
        const selectedCategory = this.getAttribute('data-category');
        
        // Update button styles
        document.querySelectorAll('.category-filter').forEach(b => {
            b.style.background = '#f1f5f9';
            b.style.color = '#64748b';
            b.style.fontWeight = '500';
        });
        this.style.background = '#0f172a';
        this.style.color = '#fff';
        this.style.fontWeight = '600';
        
        // Filter products
        const gridProducts = document.querySelectorAll('#gridView > *');
        const listProducts = document.querySelectorAll('#listView > *');
        
        gridProducts.forEach(col => {
            const categoryTag = col.querySelector('.product-category-tag')?.textContent.trim();
            const cleanedCategory = categoryTag?.replace(/.*:/,'').trim() || '';
            if (selectedCategory === '' || cleanedCategory === selectedCategory) {
                col.style.display = '';
            } else {
                col.style.display = 'none';
            }
        });
        
        listProducts.forEach(card => {
            const categorySpan = card.querySelector('span');
            const cleanedCategory = categorySpan?.textContent.trim() || '';
            if (selectedCategory === '' || cleanedCategory === selectedCategory) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    });
});

// Helper: reorder children of a container based on comparator
function sortContainer(containerSelector, comparator) {
    const container = document.querySelector(containerSelector);
    if (!container) return;
    const items = Array.from(container.children);
    items.sort(comparator);
    items.forEach(it => container.appendChild(it));
}

// Sorting handler
const sortSelect = document.getElementById('sortSelect');
if (sortSelect) {
    sortSelect.addEventListener('change', function() {
        const val = this.value;

        const compareFns = {
            'newest': (a,b) => (parseInt(a.dataset.originalIndex||0) - parseInt(b.dataset.originalIndex||0)),
            'price-asc': (a,b) => (parseInt(a.dataset.price||0) - parseInt(b.dataset.price||0)),
            'price-desc': (a,b) => (parseInt(b.dataset.price||0) - parseInt(a.dataset.price||0)),
            'name-asc': (a,b) => (a.dataset.name || '').toLowerCase().localeCompare((b.dataset.name||'').toLowerCase())
        };

        const cmp = compareFns[val] || compareFns['newest'];

        // apply to grid and list containers
        sortContainer('#gridView', cmp);
        sortContainer('#listView', cmp);
    });
}

// Grid/List view toggle
document.getElementById('gridViewBtn').addEventListener('click', function(){
    document.getElementById('gridView').classList.remove('d-none');
    document.getElementById('listView').classList.add('d-none');
    this.style.background = '#0f172a'; this.style.color = '#fff';
    document.getElementById('listViewBtn').style.background = '#f1f5f9';
    document.getElementById('listViewBtn').style.color = '#64748b';
});
document.getElementById('listViewBtn').addEventListener('click', function(){
    document.getElementById('listView').classList.remove('d-none');
    document.getElementById('gridView').classList.add('d-none');
    this.style.background = '#0f172a'; this.style.color = '#fff';
    document.getElementById('gridViewBtn').style.background = '#f1f5f9';
    document.getElementById('gridViewBtn').style.color = '#64748b';
});

// Auto-trigger filter nếu có category từ URL
(function() {
    const urlParams = new URLSearchParams(window.location.search);
    const filterCat = urlParams.get('category');
    if (filterCat) {
        const btn = Array.from(document.querySelectorAll('.category-filter')).find(b => 
            b.getAttribute('data-category') === filterCat
        );
        if (btn) {
            btn.click();
        }
    }
})();

// Add to cart handler
document.querySelectorAll('.btn-cart, .btn-cart-sm').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        const productId = this.dataset.productId;
        const btn = this;
        
        // Disable button and show loading state
        btn.disabled = true;
        btn.style.opacity = '0.6';
        
        fetch(BASE_URL + '/Cart/add/' + productId, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'quantity=1'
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
                alert('✓ ' + data.message);
            } else {
                alert('❌ Lỗi: ' + (data.message || 'Không thể thêm sản phẩm'));
            }
        })
        .catch(err => {
            console.error('Error:', err);
            alert('❌ Lỗi: ' + err.message);
        })
        .finally(() => {
            // Re-enable button
            btn.disabled = false;
            btn.style.opacity = '1';
        });
    });
});
</script>

<?php include BASE_PATH . '/app/views/shares/footer.php'; ?>
