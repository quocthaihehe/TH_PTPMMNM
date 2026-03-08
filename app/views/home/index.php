<?php include BASE_PATH . "/app/views/shares/header.php"; ?>

<!-- ===== HERO CAROUSEL ===== -->
<style>
.carousel-item.active h2 { animation: fadeInText 0s ease forwards; }
.carousel-item.active p { animation: fadeInText 0s ease forwards; }
.carousel-item.active .d-flex { animation: fadeInText 0s ease forwards; }
@keyframes fadeInText {
    from { opacity: 0; }
    to { opacity: 1; }
}
</style>
<div class="hero-carousel-wrapper">
<div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="4"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="5"></button>
    </div>
    <div class="carousel-inner">
        <div class="carousel-item active">
            <div style="height:calc(100vh - 220px); min-height:550px;background:linear-gradient(135deg,#0f172a 0%,#1e3a5f 45%,#0d47a1 100%);display:flex;align-items:center;overflow:hidden;position:relative;">
                <div style="position:absolute;right:-30px;top:-30px;width:500px;height:500px;background:rgba(255,255,255,0.03);border-radius:50%;"></div>
                <div class="container"><div style="max-width:520px;">
                    <div style="display:inline-flex;align-items:center;gap:8px;background:rgba(255,107,53,0.15);border:1px solid rgba(255,107,53,0.3);color:#ff6b35;font-size:12px;font-weight:700;padding:6px 16px;border-radius:30px;margin-bottom:18px;letter-spacing:1px;">&#128293; HOT DEAL 2026</div>
                    <h2 style="font-size:2.8rem;font-weight:800;color:#fff;line-height:1.2;margin-bottom:14px;text-shadow:0 2px 20px rgba(0,0,0,0.3);">
                        iPhone 16 Pro Max<br><span style="color:#ff6b35;">Giảm đến 30%</span></h2>
                    <p style="color:rgba(255,255,255,0.7);font-size:1rem;margin-bottom:28px;line-height:1.7;">Trải nghiệm hiệu năng đỉnh cao với chip A18 Pro, camera 48MP thế hệ mới. Màn hình ProMotion 120Hz tuyệt đẹp.</p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="<?= BASE_URL ?>/Product" style="background:#ff6b35;color:#fff;padding:13px 32px;border-radius:50px;font-weight:700;text-decoration:none;font-size:15px;display:inline-flex;align-items:center;gap:8px;" onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 8px 25px rgba(255,107,53,0.4)'" onmouseout="this.style.transform='';this.style.boxShadow=''">Mua ngay <i class="bi bi-arrow-right"></i></a>
                        <a href="<?= BASE_URL ?>/Product" style="background:rgba(255,255,255,0.1);color:#fff;padding:13px 32px;border-radius:50px;font-weight:600;text-decoration:none;font-size:15px;border:1.5px solid rgba(255,255,255,0.3);display:inline-flex;align-items:center;gap:8px;">Xem tất cả</a>
                    </div></div></div></div></div>
        <div class="carousel-item">
            <div style="height:calc(100vh - 220px); min-height:550px;background:linear-gradient(135deg,#0f2027 0%,#203a43 45%,#1a5276 100%);display:flex;align-items:center;overflow:hidden;position:relative;">
                <div class="container"><div style="max-width:520px;">
                    <div style="display:inline-flex;align-items:center;gap:8px;background:rgba(96,165,250,0.15);border:1px solid rgba(96,165,250,0.3);color:#60a5fa;font-size:12px;font-weight:700;padding:6px 16px;border-radius:30px;margin-bottom:18px;letter-spacing:1px;">&#128187; NEW ARRIVAL</div>
                    <h2 style="font-size:2.8rem;font-weight:800;color:#fff;line-height:1.2;margin-bottom:14px;">MacBook Pro M4<br><span style="color:#60a5fa;">Trả góp 0% lãi suất</span></h2>
                    <p style="color:rgba(255,255,255,0.7);font-size:1rem;margin-bottom:28px;line-height:1.7;">Chip M4 Pro mạnh mẽ, pin lên đến 22 giờ. Người đồng hành lý tưởng cho mọi công việc sáng tạo.</p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="<?= BASE_URL ?>/Product" style="background:#60a5fa;color:#0f172a;padding:13px 32px;border-radius:50px;font-weight:700;text-decoration:none;font-size:15px;display:inline-flex;align-items:center;gap:8px;">Khám phá <i class="bi bi-arrow-right"></i></a>
                        <a href="<?= BASE_URL ?>/Product" style="background:rgba(255,255,255,0.1);color:#fff;padding:13px 32px;border-radius:50px;font-weight:600;text-decoration:none;font-size:15px;border:1.5px solid rgba(255,255,255,0.3);display:inline-flex;align-items:center;gap:8px;">Xem thêm</a>
                    </div></div></div></div></div>
        <div class="carousel-item">
            <div style="height:calc(100vh - 220px); min-height:550px;background:linear-gradient(135deg,#1a0533 0%,#3b0764 45%,#6d28d9 100%);display:flex;align-items:center;overflow:hidden;position:relative;">
                <div class="container"><div style="max-width:520px;">
                    <div style="display:inline-flex;align-items:center;gap:8px;background:rgba(167,139,250,0.15);border:1px solid rgba(167,139,250,0.3);color:#a78bfa;font-size:12px;font-weight:700;padding:6px 16px;border-radius:30px;margin-bottom:18px;letter-spacing:1px;">&#127911; BEST SELLER</div>
                    <h2 style="font-size:2.8rem;font-weight:800;color:#fff;line-height:1.2;margin-bottom:14px;">Samsung Galaxy Tab S10<br><span style="color:#a78bfa;">Tặng kèm bàn phím</span></h2>
                    <p style="color:rgba(255,255,255,0.7);font-size:1rem;margin-bottom:28px;line-height:1.7;">Màn hình AMOLED 12.4", bút S-Pen tích hợp. Sản phẩm lý tưởng cho làm việc và sáng tạo.</p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="<?= BASE_URL ?>/Product" style="background:#7c3aed;color:#fff;padding:13px 32px;border-radius:50px;font-weight:700;text-decoration:none;font-size:15px;display:inline-flex;align-items:center;gap:8px;">Đặt hàng <i class="bi bi-arrow-right"></i></a>
                        <a href="<?= BASE_URL ?>/Product" style="background:rgba(255,255,255,0.1);color:#fff;padding:13px 32px;border-radius:50px;font-weight:600;text-decoration:none;font-size:15px;border:1.5px solid rgba(255,255,255,0.3);display:inline-flex;align-items:center;gap:8px;">Xem thêm</a>
                    </div></div></div></div></div>
        <div class="carousel-item">
            <div style="height:calc(100vh - 220px); min-height:550px;background:linear-gradient(135deg,#0d2438 0%,#1a4d6d 45%,#2e7d8f 100%);display:flex;align-items:center;overflow:hidden;position:relative;">
                <div class="container"><div style="max-width:520px;">
                    <div style="display:inline-flex;align-items:center;gap:8px;background:rgba(34,197,94,0.15);border:1px solid rgba(34,197,94,0.3);color:#22c55e;font-size:12px;font-weight:700;padding:6px 16px;border-radius:30px;margin-bottom:18px;letter-spacing:1px;">&#128054; KHÁCH HÀNG YÊU THÍCH</div>
                    <h2 style="font-size:2.8rem;font-weight:800;color:#fff;line-height:1.2;margin-bottom:14px;">AirPods Pro 2<br><span style="color:#22c55e;">Tiết kiệm 2 triệu</span></h2>
                    <p style="color:rgba(255,255,255,0.7);font-size:1rem;margin-bottom:28px;line-height:1.7;">Chống ồn chủ động H2, chip H2 mạnh mẽ. Âm thanh không gian cá nhân hóa tuyệt vời.</p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="<?= BASE_URL ?>/Product" style="background:#22c55e;color:#fff;padding:13px 32px;border-radius:50px;font-weight:700;text-decoration:none;font-size:15px;display:inline-flex;align-items:center;gap:8px;" onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 8px 25px rgba(34,197,94,0.4)'" onmouseout="this.style.transform='';this.style.boxShadow=''">Mua ngay <i class="bi bi-arrow-right"></i></a>
                        <a href="<?= BASE_URL ?>/Product" style="background:rgba(255,255,255,0.1);color:#fff;padding:13px 32px;border-radius:50px;font-weight:600;text-decoration:none;font-size:15px;border:1.5px solid rgba(255,255,255,0.3);display:inline-flex;align-items:center;gap:8px;">Xem thêm</a>
                    </div></div></div></div></div>
        <div class="carousel-item">
            <div style="height:calc(100vh - 220px); min-height:550px;background:linear-gradient(135deg,#3d1a38 0%,#5a2d47 45%,#9333ea 100%);display:flex;align-items:center;overflow:hidden;position:relative;">
                <div class="container"><div style="max-width:520px;">
                    <div style="display:inline-flex;align-items:center;gap:8px;background:rgba(236,72,153,0.15);border:1px solid rgba(236,72,153,0.3);color:#ec4899;font-size:12px;font-weight:700;padding:6px 16px;border-radius:30px;margin-bottom:18px;letter-spacing:1px;">💎 PREMIUM EDITION</div>
                    <h2 style="font-size:2.8rem;font-weight:800;color:#fff;line-height:1.2;margin-bottom:14px;">Apple Watch Ultra 2<br><span style="color:#ec4899;">Giảm 1.5 triệu</span></h2>
                    <p style="color:rgba(255,255,255,0.7);font-size:1rem;margin-bottom:28px;line-height:1.7;">Màu hiển thị Retina sáng 3000 nit, viền titanium bền vững. Thiết kế chuyên dùng cho các môn thể thao.</p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="<?= BASE_URL ?>/Product" style="background:#ec4899;color:#fff;padding:13px 32px;border-radius:50px;font-weight:700;text-decoration:none;font-size:15px;display:inline-flex;align-items:center;gap:8px;" onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 8px 25px rgba(236,72,153,0.4)'" onmouseout="this.style.transform='';this.style.boxShadow=''">Mua ngay <i class="bi bi-arrow-right"></i></a>
                        <a href="<?= BASE_URL ?>/Product" style="background:rgba(255,255,255,0.1);color:#fff;padding:13px 32px;border-radius:50px;font-weight:600;text-decoration:none;font-size:15px;border:1.5px solid rgba(255,255,255,0.3);display:inline-flex;align-items:center;gap:8px;">Xem thêm</a>
                    </div></div></div></div></div>
        <div class="carousel-item">
            <div style="height:calc(100vh - 220px); min-height:550px;background:linear-gradient(135deg,#1f0f2e 0%,#441753 45%,#d946ef 100%);display:flex;align-items:center;overflow:hidden;position:relative;">
                <div class="container"><div style="max-width:520px;">
                    <div style="display:inline-flex;align-items:center;gap:8px;background:rgba(251,146,60,0.15);border:1px solid rgba(251,146,60,0.3);color:#fb923c;font-size:12px;font-weight:700;padding:6px 16px;border-radius:30px;margin-bottom:18px;letter-spacing:1px;">🎮 GAMING GEAR</div>
                    <h2 style="font-size:2.8rem;font-weight:800;color:#fff;line-height:1.2;margin-bottom:14px;">Sony WH-1000XM5<br><span style="color:#fb923c;">Âm thanh vàng anh</span></h2>
                    <p style="color:rgba(255,255,255,0.7);font-size:1rem;margin-bottom:28px;line-height:1.7;">Chống ồn tốt nhất thế giới, pin 30 giờ. Trường hợp bảo vệ gọn nhẹ, trông thanh lịch.</p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="<?= BASE_URL ?>/Product" style="background:#fb923c;color:#fff;padding:13px 32px;border-radius:50px;font-weight:700;text-decoration:none;font-size:15px;display:inline-flex;align-items:center;gap:8px;" onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 8px 25px rgba(251,146,60,0.4)'" onmouseout="this.style.transform='';this.style.boxShadow=''">Mua ngay <i class="bi bi-arrow-right"></i></a>
                        <a href="<?= BASE_URL ?>/Product" style="background:rgba(255,255,255,0.1);color:#fff;padding:13px 32px;border-radius:50px;font-weight:600;text-decoration:none;font-size:15px;border:1.5px solid rgba(255,255,255,0.3);display:inline-flex;align-items:center;gap:8px;">Xem thêm</a>
                    </div></div></div></div></div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
</div>
</div>

<!-- ===== FEATURE BADGES ===== -->
<div style="background:#fff;border-bottom:1px solid #e9ecef;box-shadow:0 2px 12px rgba(0,0,0,0.04);padding:24px 0;">
    <div class="container"><div class="row g-0">
        <?php
        $features = [
            ["bi-truck","#0d6efd","Miễn phí vận chuyển","Đơn hàng từ 500K"],
            ["bi-shield-check","#10b981","Bảo hành chính hãng","12 - 24 tháng"],
            ["bi-arrow-repeat","#f59e0b","Đổi trả dễ dàng","Trong vòng 30 ngày"],
            ["bi-headset","#ff6b35","Hỗ trợ 24/7","Gọi: 0328 971 074"],
        ];
        foreach($features as $f): ?>
        <div class="col-6 col-md-3 border-end" style="border-color:#f1f5f9!important;">
            <div style="padding:18px 20px;display:flex;align-items:center;gap:14px;">
                <div style="width:46px;height:46px;background:<?= $f[1] ?>1a;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="bi <?= $f[0] ?>" style="font-size:20px;color:<?= $f[1] ?>;"></i></div>
                <div style="flex:1;min-width:0;"><div style="font-size:13px;font-weight:700;color:#1e293b;"><?= $f[2] ?></div><div style="font-size:11.5px;color:#94a3b8;margin-top:1px;"><?= $f[3] ?></div></div>
            </div></div>
        <?php endforeach; ?>
    </div></div></div>

<!-- ===== CATEGORIES ===== -->
<?php if (!empty($categories)): ?>
<div style="background:#fff;padding:56px 0 0;">
    <div class="container">
        <div class="text-start mb-5">
            <p style="font-size:12px;font-weight:700;color:#ff6b35;text-transform:uppercase;letter-spacing:1.5px;margin-bottom:8px;"><i class="bi bi-tag-fill me-2"></i>KHÁM PHÁ</p>
            <h2 style="font-size:1.8rem;font-weight:800;color:#0f172a;margin:0;line-height:1.3;">Danh mục <span style="color:#ff6b35;">sản phẩm</span></h2>
        </div>
        
        <?php
        $catColors = [
            ["bg"=>"linear-gradient(135deg,#0d6efd 0%,#0d6efd 100%)","icon"=>"bi-phone","name"=>"Điện thoại"],
            ["bg"=>"linear-gradient(135deg,#10b981 0%,#059669 100%)","icon"=>"bi-laptop","name"=>"Laptop"],
            ["bg"=>"linear-gradient(135deg,#f59e0b 0%,#d97706 100%)","icon"=>"bi-tablet","name"=>"Tablet"],
            ["bg"=>"linear-gradient(135deg,#ec4899 0%,#db2777 100%)","icon"=>"bi-headphones","name"=>"Phụ kiện"],
            ["bg"=>"linear-gradient(135deg,#7c3aed 0%,#6d28d9 100%)","icon"=>"bi-watch","name"=>"Đồ dùng"],
            ["bg"=>"linear-gradient(135deg,#06b6d4 0%,#0891b2 100%)","icon"=>"bi-camera","name"=>"Camera"],
        ];
        
        $featured = array_slice($categories, 0, 4);
        $more = array_slice($categories, 4);
        ?>
        
        <!-- Featured Categories -->
        <div class="row g-3 mb-5">
            <?php foreach($featured as $i => $cat): 
                $style = $catColors[$i % count($catColors)];
            ?>
            <div class="col-6 col-md-3"><a href="<?= BASE_URL ?>/Product?category=<?= urlencode($cat->name) ?>" style="text-decoration:none;display:block;">
                <div style="background:<?= $style['bg'] ?>;border-radius:12px;padding:32px 24px;text-align:center;box-shadow:0 2px 8px rgba(0,0,0,0.05);transition:all 0.35s cubic-bezier(0.4,0,0.2,1);position:relative;overflow:hidden;"
                     onmouseover="this.style.transform='translateY(-6px) scale(1.02)';this.style.boxShadow='0 16px 40px rgba(0,0,0,0.15)';this.style.cursor='pointer';"
                     onmouseout="this.style.transform='translateY(0) scale(1)';this.style.boxShadow='0 2px 8px rgba(0,0,0,0.05)';">
                    <div style="position:absolute;top:-50%;right:-50%;width:300px;height:300px;background:rgba(255,255,255,0.1);border-radius:50%;"></div>
                    <div style="position:relative;z-index:1;">
                        <div style="width:70px;height:70px;background:rgba(255,255,255,0.2);border-radius:12px;display:flex;align-items:center;justify-content:center;margin:0 auto 18px;backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,0.3);">
                            <i class="bi <?= $style['icon'] ?>" style="font-size:32px;color:#fff;"></i>
                        </div>
                        <div style="font-size:14px;font-weight:700;color:#fff;line-height:1.4;text-shadow:0 2px 4px rgba(0,0,0,0.1);"><?= htmlspecialchars($cat->name) ?></div>
                    </div>
                </div></a></div>
            <?php endforeach; ?>
        </div>
        
        <!-- More Categories (if any) -->
        <?php if (!empty($more)): ?>
        <div class="row g-3 mb-5">
            <?php foreach($more as $i => $cat): 
                $idx = (4 + $i) % count($catColors);
                $color = $catColors[$idx]['bg'];
                $icon = $catColors[$idx]['icon'];
            ?>
            <div class="col-6 col-sm-4 col-md-3 col-lg-2"><a href="<?= BASE_URL ?>/Product?category=<?= urlencode($cat->name) ?>" style="text-decoration:none;display:block;">
                <div style="background:#f8fbff;border-radius:10px;padding:20px 16px;text-align:center;box-shadow:0 2px 8px rgba(0,0,0,0.04);transition:all 0.3s;border:2px solid transparent;"
                     onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 20px rgba(0,0,0,0.08)';this.style.borderColor='#e5e7eb';"
                     onmouseout="this.style.transform='';this.style.boxShadow='0 2px 8px rgba(0,0,0,0.04)';this.style.borderColor='transparent';">
                    <div style="width:52px;height:52px;background:linear-gradient(135deg,#f0f9ff,#e0f2ff);border-radius:10px;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;"><i class="bi <?= $icon ?>" style="font-size:22px;color:#0d6efd;"></i></div>
                    <div style="font-size:13px;font-weight:600;color:#1e293b;line-height:1.4;"><?= htmlspecialchars($cat->name) ?></div>
                </div></a></div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div></div>
<?php endif; ?>

<!-- ===== FEATURED PRODUCTS ===== -->
<div style="background:#fff; padding-bottom:60px;">
<div class="container" style="padding-top:20px;">
    <div class="d-flex justify-content-between align-items-end mb-5"><div style="flex:1;">
        <p style="font-size:12px;font-weight:700;color:#ff6b35;text-transform:uppercase;letter-spacing:1.5px;margin-bottom:8px;"><i class="bi bi-fire me-2"></i>NỔI BẬT</p>
        <h2 style="font-size:1.6rem;font-weight:800;color:#0f172a;margin-bottom:12px;line-height:1.3;">Sản phẩm <span style="color:#ff6b35;">bán chạy</span></h2>
        <div style="width:48px;height:3px;background:linear-gradient(90deg,#ff6b35,#0d6efd);border-radius:2px;"></div>
    </div>
    <a href="<?= BASE_URL ?>/Product" style="color:#0d6efd;text-decoration:none;font-weight:600;font-size:13px;display:flex;align-items:center;gap:5px;white-space:nowrap;margin-left:20px;">Xem tất cả <i class="bi bi-arrow-right"></i></a></div>

    <?php if (empty($featuredProducts)): ?>
    <div class="text-center py-5">
        <div style="width:100px;height:100px;background:#f0f4f8;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;"><i class="bi bi-box-seam" style="font-size:48px;color:#cbd5e1;"></i></div>
        <h5 style="color:#64748b;font-weight:600;">Chưa có sản phẩm nào</h5>
        <p style="color:#94a3b8;font-size:14px;">Hãy thêm sản phẩm đầu tiên!</p>
        <a href="<?= BASE_URL ?>/Product/add" style="background:#ff6b35;color:#fff;padding:10px 28px;border-radius:10px;font-weight:600;text-decoration:none;display:inline-block;margin-top:8px;"><i class="bi bi-plus-lg me-2"></i>Thêm sản phẩm</a>
    </div>
    <?php else: ?>
    <div class="row g-3 g-md-4">
        <?php foreach ($featuredProducts as $product): ?>
        <div class="col-6 col-md-4 col-lg-3"><div class="product-card card">
            <div class="product-img-wrapper">
                <?php 
                    $has_image = !empty($product->image);
                    $img_url = $has_image ? BASE_URL . '/uploads/' . htmlspecialchars(basename($product->image)) : '';
                ?>
                <?php if ($has_image): ?>
                    <img 
                        src="<?= $img_url ?>" 
                        alt="<?= htmlspecialchars($product->name) ?>"
                        style="width:100%; height:100%;"
                        onerror="this.onerror=null; this.src='data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 400 400%22><rect fill=%22%23f1f5f9%22 width=%22400%22 height=%22400%22/><text x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dy=%22.3em%22 fill=%22%23cbd5e1%22 font-size=%2250%22>Không có</text></svg>'">
                <?php else: ?>
                    <div class="placeholder-img" style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; background:#f1f5f9;">
                        <i class="bi bi-image-alt" style="font-size:48px; color:#cbd5e1;"></i>
                        <span style="text-align: center; color:#cbd5e1; margin-top: 10px;">Không có ảnh</span>
                    </div>
                <?php endif; ?>
                <span class="product-badge">HOT</span>
                <div class="product-overlay">
                    <a href="<?= BASE_URL ?>/Product/show/<?= $product->id ?>" class="overlay-btn" title="Xem chi tiết"><i class="bi bi-eye"></i></a>
                    <a href="<?= BASE_URL ?>/Product/edit/<?= $product->id ?>" class="overlay-btn" title="Chỉnh sửa"><i class="bi bi-pencil"></i></a>
                    <a href="<?= BASE_URL ?>/Product/delete/<?= $product->id ?>" class="overlay-btn" title="Xóa" onclick="return confirm('Xóa sản phẩm này?')" style="color:#dc3545;"><i class="bi bi-trash"></i></a>
                </div></div>
            <div class="card-body-custom">
                <div class="product-category-tag"><i class="bi bi-tag me-1"></i><?= !empty($product->category_name) ? htmlspecialchars($product->category_name) : "Chưa phân loại" ?></div>
                <h5 class="product-name"><?= htmlspecialchars($product->name) ?></h5>
                <p class="product-desc"><?= htmlspecialchars($product->description ?? "") ?></p>
                <div class="product-price"><?= number_format($product->price, 0, ",", ".") ?>đ</div>
                <div class="d-flex gap-2">
                    <a href="<?= BASE_URL ?>/Product/show/<?= $product->id ?>" class="btn-view flex-shrink-0" style="flex:0 0 38px;padding:8px 0;"><i class="bi bi-eye"></i></a>
                    <button type="button" class="btn-cart" data-product-id="<?= $product->id ?>" onclick="addToCartFromHome(event, this)"><i class="bi bi-cart-plus-fill"></i> <span class="d-none d-sm-inline">Thêm giỏ</span></button>
                </div></div></div></div>
        <?php endforeach; ?>
    </div><?php endif; ?>
</div>
</div>

<?php include BASE_PATH . "/app/views/shares/footer.php"; ?>
