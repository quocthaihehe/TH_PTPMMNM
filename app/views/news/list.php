<?php include BASE_PATH . '/app/views/shares/header.php'; ?>

<!-- ===== PAGE HERO ===== -->
<div style="background:linear-gradient(135deg,#0f172a 0%,#1e3a5f 100%);padding:48px 0 36px;">
    <div class="container">
        <div>
            <h1 style="font-size:2rem;font-weight:800;color:#fff;margin:0 0 8px 0;">
                Tin tức & Cập nhật
            </h1>
            <p style="font-size:15px;color:rgba(255,255,255,0.7);margin:0;max-width:500px;">
                Khám phá những bài viết mới nhất về công nghệ, sản phẩm và xu hướng thị trường
            </p>
        </div>
    </div>
</div>

<!-- ===== CATEGORIES ===== -->
<div style="background:#fff;border-bottom:1px solid #e9ecef;position:sticky;top:105px;z-index:100;box-shadow:0 2px 10px rgba(0,0,0,0.05);">
    <div class="container">
        <div class="d-flex align-items-center gap-2 py-2 flex-wrap">
            <span style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.5px;">Chuyên mục:</span>
            <button class="btn btn-sm news-filter" data-category="" style="background:#0f172a;color:#fff;border:none;border-radius:6px;padding:6px 14px;font-size:12px;font-weight:600;">Tất cả</button>
            <button class="btn btn-sm news-filter" data-category="Công nghệ" style="background:#f1f5f9;color:#64748b;border:none;border-radius:6px;padding:6px 14px;font-size:12px;font-weight:500;">Công nghệ</button>
            <button class="btn btn-sm news-filter" data-category="Sản phẩm" style="background:#f1f5f9;color:#64748b;border:none;border-radius:6px;padding:6px 14px;font-size:12px;font-weight:500;">Sản phẩm</button>
            <button class="btn btn-sm news-filter" data-category="Khuyến mãi" style="background:#f1f5f9;color:#64748b;border:none;border-radius:6px;padding:6px 14px;font-size:12px;font-weight:500;">Khuyến mãi</button>
            <button class="btn btn-sm news-filter" data-category="Hướng dẫn" style="background:#f1f5f9;color:#64748b;border:none;border-radius:6px;padding:6px 14px;font-size:12px;font-weight:500;">Hướng dẫn</button>
        </div>
    </div>
</div>

<!-- ===== NEWS GRID ===== -->
<div class="container py-5">
    <div class="row g-4">
        <!-- Featured Article -->
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm rounded-3 overflow-hidden news-item" data-category="Công nghệ" style="box-shadow:0 2px 8px rgba(0,0,0,0.06);transition:all 0.3s;">
                <div style="height:320px;background:linear-gradient(135deg,#0d6efd 0%,#0d6efd 100%);display:flex;align-items:center;justify-content:center;color:#fff;font-size:14px;text-align:center;position:relative;overflow:hidden;">
                    <div style="position:absolute;top:-30%;right:-30%;width:400px;height:400px;background:rgba(255,255,255,0.1);border-radius:50%;"></div>
                    <div style="position:relative;z-index:1;">
                        <i class="bi bi-lightning-charge-fill" style="font-size:64px;"></i>
                    </div>
                </div>
                <div class="p-4">
                    <div style="display:flex;align-items:center;gap:8px;margin-bottom:12px;">
                        <span style="background:#e0f2ff;color:#0d6efd;font-size:11px;font-weight:700;padding:4px 12px;border-radius:6px;">Công nghệ</span>
                        <span style="color:#94a3b8;font-size:12px;">5 ngày trước</span>
                    </div>
                    <h3 style="font-size:1.3rem;font-weight:800;color:#0f172a;margin:0 0 10px 0;line-height:1.4;">
                        iPhone 16 Pro Max chính thức ra mắt với A18 Pro siêu mạnh
                    </h3>
                    <p style="color:#64748b;font-size:14px;margin:0 0 16px 0;line-height:1.6;">
                        Apple vừa công bố dòng iPhone 16 mới với chip A18 Pro tăng hiệu năng 50%, camera 48MP nâng cấp và hệ thống ProMotion 120Hz cải tiến.
                    </p>
                    <a href="#" style="color:#0d6efd;text-decoration:none;font-weight:600;font-size:13px;display:inline-flex;align-items:center;gap:6px;">
                        Đọc thêm <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Sidebar News -->
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 overflow-hidden news-item mb-3" data-category="Sản phẩm" style="box-shadow:0 2px 8px rgba(0,0,0,0.06);transition:all 0.3s;">
                <div style="height:180px;background:linear-gradient(135deg,#10b981 0%,#059669 100%);display:flex;align-items:center;justify-content:center;color:#fff;">
                    <i class="bi bi-laptop" style="font-size:48px;"></i>
                </div>
                <div class="p-3">
                    <div style="display:flex;align-items:center;gap:6px;margin-bottom:8px;flex-wrap:wrap;">
                        <span style="background:#d1f4f3;color:#10b981;font-size:10px;font-weight:700;padding:3px 10px;border-radius:4px;">Sản phẩm</span>
                        <span style="color:#94a3b8;font-size:11px;">3 ngày trước</span>
                    </div>
                    <h5 style="font-size:13px;font-weight:700;color:#0f172a;margin:0 0 8px 0;line-height:1.3;">
                        MacBook Pro M4 mạnh mẽ nhất
                    </h5>
                    <p style="color:#94a3b8;font-size:12px;margin:0;line-height:1.5;">Năng suất cực đỉnh, pin 22h liên tục.</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-3 overflow-hidden news-item mb-3" data-category="Khuyến mãi" style="box-shadow:0 2px 8px rgba(0,0,0,0.06);transition:all 0.3s;">
                <div style="height:180px;background:linear-gradient(135deg,#f59e0b 0%,#d97706 100%);display:flex;align-items:center;justify-content:center;color:#fff;">
                    <i class="bi bi-tag-fill" style="font-size:48px;"></i>
                </div>
                <div class="p-3">
                    <div style="display:flex;align-items:center;gap:6px;margin-bottom:8px;flex-wrap:wrap;">
                        <span style="background:#fff8e1;color:#f59e0b;font-size:10px;font-weight:700;padding:3px 10px;border-radius:4px;">Khuyến mãi</span>
                        <span style="color:#94a3b8;font-size:11px;">1 ngày trước</span>
                    </div>
                    <h5 style="font-size:13px;font-weight:700;color:#0f172a;margin:0 0 8px 0;line-height:1.3;">
                        Giảm giá 30% toàn bộ AirPods
                    </h5>
                    <p style="color:#94a3b8;font-size:12px;margin:0;line-height:1.5;">Chương trình khuyến mãi tháng 3.</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-3 overflow-hidden news-item" data-category="Hướng dẫn" style="box-shadow:0 2px 8px rgba(0,0,0,0.06);transition:all 0.3s;">
                <div style="height:180px;background:linear-gradient(135deg,#7c3aed 0%,#6d28d9 100%);display:flex;align-items:center;justify-content:center;color:#fff;">
                    <i class="bi bi-book-fill" style="font-size:48px;"></i>
                </div>
                <div class="p-3">
                    <div style="display:flex;align-items:center;gap:6px;margin-bottom:8px;flex-wrap:wrap;">
                        <span style="background:#f3e8ff;color:#7c3aed;font-size:10px;font-weight:700;padding:3px 10px;border-radius:4px;">Hướng dẫn</span>
                        <span style="color:#94a3b8;font-size:11px;">2 ngày trước</span>
                    </div>
                    <h5 style="font-size:13px;font-weight:700;color:#0f172a;margin:0 0 8px 0;line-height:1.3;">
                        Cách bảo vệ pin iPhone
                    </h5>
                    <p style="color:#94a3b8;font-size:12px;margin:0;line-height:1.5;">Mẹo kéo dài tuổi thọ pin.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- More Articles -->
    <div class="row g-4 mt-5">
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 overflow-hidden news-item" data-category="Công nghệ" style="box-shadow:0 2px 8px rgba(0,0,0,0.06);transition:all 0.3s;height:100%;">
                <div style="height:200px;background:linear-gradient(135deg,#06b6d4 0%,#0891b2 100%);display:flex;align-items:center;justify-content:center;color:#fff;overflow:hidden;position:relative;">
                    <div style="position:absolute;width:100%;height:100%;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-robot" style="font-size:56px;"></i>
                    </div>
                </div>
                <div class="p-4">
                    <div style="display:flex;align-items:center;gap:8px;margin-bottom:12px;">
                        <span style="background:#cffafe;color:#06b6d4;font-size:11px;font-weight:700;padding:4px 12px;border-radius:6px;">Công nghệ</span>
                        <span style="color:#94a3b8;font-size:12px;">4 ngày trước</span>
                    </div>
                    <h4 style="font-size:14px;font-weight:700;color:#0f172a;margin:0 0 10px 0;line-height:1.4;">AI sẽ thay đổi ngành điện tử như thế nào?</h4>
                    <p style="color:#64748b;font-size:13px;margin:0;line-height:1.6;">Phân tích về tác động của công nghệ AI đến tương lai thiết bị di động và máy tính.</p>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 overflow-hidden news-item" data-category="Sản phẩm" style="box-shadow:0 2px 8px rgba(0,0,0,0.06);transition:all 0.3s;height:100%;">
                <div style="height:200px;background:linear-gradient(135deg,#ec4899 0%,#db2777 100%);display:flex;align-items:center;justify-content:center;color:#fff;overflow:hidden;position:relative;">
                    <div style="position:absolute;width:100%;height:100%;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-watch" style="font-size:56px;"></i>
                    </div>
                </div>
                <div class="p-4">
                    <div style="display:flex;align-items:center;gap:8px;margin-bottom:12px;">
                        <span style="background:#ffe0f0;color:#ec4899;font-size:11px;font-weight:700;padding:4px 12px;border-radius:6px;">Sản phẩm</span>
                        <span style="color:#94a3b8;font-size:12px;">6 ngày trước</span>
                    </div>
                    <h4 style="font-size:14px;font-weight:700;color:#0f172a;margin:0 0 10px 0;line-height:1.4;">Apple Watch Ultra 2 đánh giá chi tiết</h4>
                    <p style="color:#64748b;font-size:13px;margin:0;line-height:1.6;">Đồng hồ thông minh cao cấp với tính năng sức khỏe toàn diện và pin lâu durable.</p>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 overflow-hidden news-item" data-category="Khuyến mãi" style="box-shadow:0 2px 8px rgba(0,0,0,0.06);transition:all 0.3s;height:100%;">
                <div style="height:200px;background:linear-gradient(135deg,#ff6b35 0%,#ff8c42 100%);display:flex;align-items:center;justify-content:center;color:#fff;overflow:hidden;position:relative;">
                    <div style="position:absolute;width:100%;height:100%;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-gift-fill" style="font-size:56px;"></i>
                    </div>
                </div>
                <div class="p-4">
                    <div style="display:flex;align-items:center;gap:8px;margin-bottom:12px;">
                        <span style="background:#ffe8db;color:#ff6b35;font-size:11px;font-weight:700;padding:4px 12px;border-radius:6px;">Khuyến mãi</span>
                        <span style="color:#94a3b8;font-size:12px;">Hôm nay</span>
                    </div>
                    <h4 style="font-size:14px;font-weight:700;color:#0f172a;margin:0 0 10px 0;line-height:1.4;">Mua 2 tặng 1 cho các phụ kiện</h4>
                    <p style="color:#64748b;font-size:13px;margin:0;line-height:1.6;">Chương trình khuyến mãi đặc biệt cho tất cả phụ kiện công nghệ trong tháng này.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Filter by category
document.querySelectorAll('.news-filter').forEach(btn => {
    btn.addEventListener('click', function() {
        const selectedCategory = this.getAttribute('data-category');
        
        // Update button styles
        document.querySelectorAll('.news-filter').forEach(b => {
            b.style.background = '#f1f5f9';
            b.style.color = '#64748b';
            b.style.fontWeight = '500';
        });
        this.style.background = '#0f172a';
        this.style.color = '#fff';
        this.style.fontWeight = '600';
        
        // Filter articles
        document.querySelectorAll('.news-item').forEach(item => {
            const itemCategory = item.getAttribute('data-category');
            if (selectedCategory === '' || itemCategory === selectedCategory) {
                item.style.display = '';
                item.style.animation = 'fadeIn 0.3s ease';
            } else {
                item.style.display = 'none';
            }
        });
    });
});
</script>

<style>
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
.card {
    transition: all 0.3s ease;
}
.card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1) !important;
}
</style>

<?php include BASE_PATH . '/app/views/shares/footer.php'; ?>
