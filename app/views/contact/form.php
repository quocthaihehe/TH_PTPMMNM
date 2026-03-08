<?php include BASE_PATH . '/app/views/shares/header.php'; ?>

<!-- ===== PAGE HERO ===== -->
<div style="background:linear-gradient(135deg,#0f172a 0%,#1e3a5f 100%);padding:48px 0 36px;">
    <div class="container">
        <div>
            <h1 style="font-size:2rem;font-weight:800;color:#fff;margin:0 0 8px 0;">
                Liên hệ với chúng tôi
            </h1>
            <p style="font-size:15px;color:rgba(255,255,255,0.7);margin:0;max-width:500px;">
                Chúng tôi luôn sẵn sàng lắng nghe và giải đáp mọi câu hỏi của bạn
            </p>
        </div>
    </div>
</div>

<!-- ===== MAIN CONTENT ===== -->
<div class="container py-5">
    <div class="row g-4">
        <!-- Contact Form -->
        <div class="col-12 col-lg-7">
            <div class="card border-0 shadow-sm rounded-3" style="box-shadow:0 2px 8px rgba(0,0,0,0.06);">
                <div class="p-5">
                    <h3 style="font-size:1.25rem;font-weight:800;color:#0f172a;margin:0 0 24px 0;">
                        Gửi tin nhắn cho chúng tôi
                    </h3>
                    
                    <form id="contactForm" method="POST" action="/Contact">
                        <!-- Name -->
                        <div class="mb-4">
                            <label style="display:block;font-size:12px;font-weight:700;color:#0f172a;margin-bottom:8px;text-transform:uppercase;letter-spacing:0.5px;">
                                Họ và tên
                            </label>
                            <input 
                                type="text" 
                                name="name" 
                                class="form-control" 
                                placeholder="Nhập họ tên của bạn"
                                style="border:1px solid #e2e8f0;border-radius:6px;padding:10px 12px;font-size:14px;background:#fff;transition:border 0.2s;"
                                required
                            />
                        </div>

                        <!-- Email -->
                        <div class="mb-4">
                            <label style="display:block;font-size:12px;font-weight:700;color:#0f172a;margin-bottom:8px;text-transform:uppercase;letter-spacing:0.5px;">
                                Email
                            </label>
                            <input 
                                type="email" 
                                name="email" 
                                class="form-control" 
                                placeholder="your@email.com"
                                style="border:1px solid #e2e8f0;border-radius:6px;padding:10px 12px;font-size:14px;background:#fff;transition:border 0.2s;"
                                required
                            />
                        </div>

                        <!-- Phone -->
                        <div class="mb-4">
                            <label style="display:block;font-size:12px;font-weight:700;color:#0f172a;margin-bottom:8px;text-transform:uppercase;letter-spacing:0.5px;">
                                Số điện thoại
                            </label>
                            <input 
                                type="tel" 
                                name="phone" 
                                class="form-control" 
                                placeholder="0123 456 789"
                                style="border:1px solid #e2e8f0;border-radius:6px;padding:10px 12px;font-size:14px;background:#fff;transition:border 0.2s;"
                            />
                        </div>

                        <!-- Subject -->
                        <div class="mb-4">
                            <label style="display:block;font-size:12px;font-weight:700;color:#0f172a;margin-bottom:8px;text-transform:uppercase;letter-spacing:0.5px;">
                                Chủ đề
                            </label>
                            <input 
                                type="text" 
                                name="subject" 
                                class="form-control" 
                                placeholder="Vấn đề hoặc câu hỏi của bạn"
                                style="border:1px solid #e2e8f0;border-radius:6px;padding:10px 12px;font-size:14px;background:#fff;transition:border 0.2s;"
                                required
                            />
                        </div>

                        <!-- Type -->
                        <div class="mb-4">
                            <label style="display:block;font-size:12px;font-weight:700;color:#0f172a;margin-bottom:8px;text-transform:uppercase;letter-spacing:0.5px;">
                                Loại yêu cầu
                            </label>
                            <select 
                                name="type" 
                                class="form-control"
                                style="border:1px solid #e2e8f0;border-radius:6px;padding:10px 12px;font-size:14px;background:#fff;transition:border 0.2s;"
                            >
                                <option value="">-- Chọn loại --</option>
                                <option value="Hỗ trợ khách hàng">Hỗ trợ khách hàng</option>
                                <option value="Tư vấn sản phẩm">Tư vấn sản phẩm</option>
                                <option value="Báo cáo vấn đề">Báo cáo vấn đề</option>
                                <option value="Hợp tác kinh doanh">Hợp tác kinh doanh</option>
                                <option value="Khác">Khác</option>
                            </select>
                        </div>

                        <!-- Message -->
                        <div class="mb-4">
                            <label style="display:block;font-size:12px;font-weight:700;color:#0f172a;margin-bottom:8px;text-transform:uppercase;letter-spacing:0.5px;">
                                Nội dung
                            </label>
                            <textarea 
                                name="message" 
                                class="form-control" 
                                rows="6"
                                placeholder="Hãy cho chúng tôi biết thêm chi tiết..."
                                style="border:1px solid #e2e8f0;border-radius:6px;padding:10px 12px;font-size:14px;background:#fff;font-family:inherit;resize:vertical;transition:border 0.2s;"
                                required
                            ></textarea>
                        </div>

                        <!-- Checkbox Agreement -->
                        <div class="mb-4">
                            <div style="display:flex;align-items:flex-start;gap:10px;">
                                <input 
                                    type="checkbox" 
                                    name="agree" 
                                    id="agreeCheckbox"
                                    style="margin-top:5px;width:18px;height:18px;cursor:pointer;accent-color:#ff6b35;"
                                    required
                                />
                                <label for="agreeCheckbox" style="cursor:pointer;font-size:13px;color:#64748b;margin:0;">
                                    Tôi đồng ý với <a href="#" style="color:#0d6efd;text-decoration:none;font-weight:600;">chính sách bảo mật</a> và sẵn sàng nhận thông tin từ chúng tôi
                                </label>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button 
                            type="submit" 
                            class="btn w-100"
                            style="background:#ff6b35;color:#fff;border:none;border-radius:6px;padding:12px 24px;font-size:14px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;cursor:pointer;transition:all 0.2s;"
                        >
                            <i class="bi bi-send me-2"></i> Gửi tin nhắn
                        </button>
                    </form>

                    <!-- Success Message -->
                    <div id="successMessage" style="display:none;margin-top:20px;padding:15px 20px;background:#d1f4f3;border-left:4px solid #10b981;border-radius:6px;">
                        <div style="display:flex;align-items:center;gap:10px;">
                            <i class="bi bi-check-circle-fill" style="color:#10b981;font-size:20px;"></i>
                            <div>
                                <strong style="color:#10b981;">Cảm ơn bạn!</strong>
                                <p style="color:#067857;font-size:13px;margin:4px 0 0 0;">Chúng tôi đã nhận được tin nhắn của bạn. Sẽ phản hồi sớm nhất có thể.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Information -->
        <div class="col-12 col-lg-5">
            <!-- Info Box 1 -->
            <div class="card border-0 shadow-sm rounded-3 mb-4" style="box-shadow:0 2px 8px rgba(0,0,0,0.06);">
                <div class="p-4">
                    <div style="display:flex;align-items:center;gap:16px;margin-bottom:20px;">
                        <div style="width:56px;height:56px;background:linear-gradient(135deg,#0d6efd 0%,#0d6efd 100%);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;">
                            <i class="bi bi-geo-alt-fill" style="font-size:24px;"></i>
                        </div>
                        <div>
                            <h5 style="font-size:14px;font-weight:700;color:#0f172a;margin:0 0 4px 0;">Địa chỉ</h5>
                            <p style="color:#64748b;font-size:13px;margin:0;line-height:1.5;">
                                123 Đường Nguyễn Huệ<br/>
                                Quận 1, TP. Hồ Chí Minh
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Info Box 2 -->
            <div class="card border-0 shadow-sm rounded-3 mb-4" style="box-shadow:0 2px 8px rgba(0,0,0,0.06);">
                <div class="p-4">
                    <div style="display:flex;align-items:center;gap:16px;margin-bottom:20px;">
                        <div style="width:56px;height:56px;background:linear-gradient(135deg,#10b981 0%,#059669 100%);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;">
                            <i class="bi bi-telephone-fill" style="font-size:24px;"></i>
                        </div>
                        <div>
                            <h5 style="font-size:14px;font-weight:700;color:#0f172a;margin:0 0 4px 0;">Điện thoại</h5>
                            <p style="color:#64748b;font-size:13px;margin:0;line-height:1.5;">
                                <a href="tel:0283634567" style="color:#64748b;text-decoration:none;">(028) 3634 567</a><br/>
                                <a href="tel:0901234567" style="color:#64748b;text-decoration:none;">0901 234 567</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Info Box 3 -->
            <div class="card border-0 shadow-sm rounded-3 mb-4" style="box-shadow:0 2px 8px rgba(0,0,0,0.06);">
                <div class="p-4">
                    <div style="display:flex;align-items:center;gap:16px;margin-bottom:20px;">
                        <div style="width:56px;height:56px;background:linear-gradient(135deg,#f59e0b 0%,#d97706 100%);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;">
                            <i class="bi bi-envelope-fill" style="font-size:24px;"></i>
                        </div>
                        <div>
                            <h5 style="font-size:14px;font-weight:700;color:#0f172a;margin:0 0 4px 0;">Email</h5>
                            <p style="color:#64748b;font-size:13px;margin:0;line-height:1.5;">
                                <a href="mailto:info@techzone.vn" style="color:#64748b;text-decoration:none;">info@techzone.vn</a><br/>
                                <a href="mailto:support@techzone.vn" style="color:#64748b;text-decoration:none;">support@techzone.vn</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Info Box 4 -->
            <div class="card border-0 shadow-sm rounded-3" style="box-shadow:0 2px 8px rgba(0,0,0,0.06);">
                <div class="p-4">
                    <div style="display:flex;align-items:center;gap:16px;margin-bottom:20px;">
                        <div style="width:56px;height:56px;background:linear-gradient(135deg,#7c3aed 0%,#6d28d9 100%);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;">
                            <i class="bi bi-clock-fill" style="font-size:24px;"></i>
                        </div>
                        <div>
                            <h5 style="font-size:14px;font-weight:700;color:#0f172a;margin:0 0 4px 0;">Giờ làm việc</h5>
                            <p style="color:#64748b;font-size:13px;margin:0;line-height:1.5;">
                                Thứ 2 - Thứ 6: 8:00 - 17:00<br/>
                                Thứ 7 - CN: 9:00 - 16:00
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Newsletter Signup -->
            <div class="card border-0 shadow-sm rounded-3 mt-4" style="box-shadow:0 2px 8px rgba(0,0,0,0.06);background:linear-gradient(135deg,#f0f4f8,#e9ecef);">
                <div class="p-4">
                    <h5 style="font-size:14px;font-weight:700;color:#0f172a;margin:0 0 12px 0;">Đăng ký nhận tin tức</h5>
                    <p style="font-size:13px;color:#64748b;margin:0 0 16px 0;line-height:1.5;">Nhận những cập nhật sản phẩm mới và ưu đãi đặc biệt hàng tuần</p>
                    <div style="display:flex;gap:8px;">
                        <input 
                            type="email" 
                            placeholder="Email của bạn"
                            style="flex:1;border:1px solid #e2e8f0;border-radius:6px;padding:10px 12px;font-size:13px;"
                        />
                        <button 
                            style="background:#ff6b35;color:#fff;border:none;border-radius:6px;padding:10px 16px;font-weight:600;cursor:pointer;transition:all 0.2s;"
                        >
                            <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Hover effects for form inputs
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

// Form submission simulation
document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Show success message
    document.getElementById('successMessage').style.display = 'block';
    
    // Reset form
    this.reset();
    
    // Hide success message after 5 seconds
    setTimeout(() => {
        document.getElementById('successMessage').style.display = 'none';
    }, 5000);
});
</script>

<?php include BASE_PATH . '/app/views/shares/footer.php'; ?>
