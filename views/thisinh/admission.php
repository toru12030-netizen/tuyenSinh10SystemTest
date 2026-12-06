<div class="card">
    <div class="card-header">
        <h3 class="card-title">🎓 Tra Cứu Kết Quả Trúng Tuyển & Xác Nhận Nhập Học</h3>
    </div>

    <?php if (!$admission): ?>
    <div style="text-align: center; padding: 48px 20px;">
        <div style="font-size: 56px; margin-bottom: 16px;">⏳</div>
        <h3 style="font-size: 20px; font-weight: 700; color: #1e293b; margin-bottom: 8px;">Kết Quả Xét Tuyển Đang Được Xử Lý</h3>
        <p style="color: #64748b; font-size: 14px;">
            Sở Giáo dục & Đào tạo chưa chính thức công bố điểm chuẩn và danh sách trúng tuyển. Vui lòng quay lại sau!
        </p>
    </div>
    <?php else: 
        $isAdmitted = str_starts_with($admission['KetQua'], 'TrungTuyen');
    ?>
    <div style="background: <?= $isAdmitted ? '#ecfdf5' : '#fef2f2' ?>; border: 2px solid <?= $isAdmitted ? '#10b981' : '#ef4444' ?>; border-radius: 16px; padding: 32px; text-align: center; margin-bottom: 24px;">
        <div style="font-size: 64px; margin-bottom: 12px;"><?= $isAdmitted ? '🎉' : '💬' ?></div>
        <h2 style="font-size: 26px; font-weight: 800; color: <?= $isAdmitted ? '#065f46' : '#991b1b' ?>; margin-bottom: 8px;">
            <?= $isAdmitted ? 'CHÚC MỪNG BẠN ĐÃ TRÚNG TUYỂN!' : 'RẤT TIẾC, BẠN CHƯA TRÚNG TUYỂN ĐỢT 1' ?>
        </h2>
        
        <?php if ($isAdmitted): ?>
        <p style="font-size: 18px; color: #047857; margin-bottom: 16px;">
            Trúng tuyển vào: <strong style="font-size: 22px; color: #064e3b;"><?= htmlspecialchars($admission['TenTruongTHPT']) ?></strong>
            (<?= htmlspecialchars($admission['KetQua']) ?>)
        </p>
        <div style="font-size: 15px; color: #065f46;">
            Điểm xét tuyển của bạn: <strong><?= htmlspecialchars($admission['DiemXetTuyen']) ?></strong> điểm
        </div>
        <?php else: ?>
        <p style="font-size: 16px; color: #b91c1c; margin-bottom: 12px;">
            Điểm xét tuyển của bạn: <strong><?= htmlspecialchars($admission['DiemXetTuyen']) ?></strong> điểm. Bạn chưa đủ điểm trúng tuyển vào các nguyện vọng đã đăng ký.
        </p>
        <p style="font-size: 14px; color: #991b1b;">
            Vui lòng theo dõi các đợt <strong>Xét tuyển bổ sung (Đợt 2)</strong> của các trường THPT còn chỉ tiêu tuyển sinh!
        </p>
        <?php endif; ?>
    </div>

    <?php if ($isAdmitted): ?>
    <div class="card" style="border: 1px solid #a7f3d0; background: #ffffff;">
        <h4 style="font-size: 16px; font-weight: 700; color: #1e293b; margin-bottom: 16px;">
            📝 Thủ Tục Xác Nhận Nhập Học Trực Tuyến
        </h4>
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
            <div>
                Trạng thái hiện tại: 
                <span class="badge <?= ($admission['TrangThaiXacNhan'] ?? '') === 'DaNhapHoc' ? 'badge-success' : 'badge-warning' ?>" style="font-size: 14px;">
                    <?= ($admission['TrangThaiXacNhan'] ?? '') === 'DaNhapHoc' ? '✅ ĐÃ XÁC NHẬN NHẬP HỌC' : 'Chưa xác nhận' ?>
                </span>
                <?php if (!empty($admission['ThoiGianXacNhan'])): ?>
                <div style="font-size: 12px; color: #64748b; margin-top: 4px;">Thời gian xác nhận: <?= $admission['ThoiGianXacNhan'] ?></div>
                <?php endif; ?>
            </div>
            
            <?php if (($admission['TrangThaiXacNhan'] ?? '') !== 'DaNhapHoc'): ?>
            <form action="index.php?controller=thisinh&action=confirmEnrollment" method="POST">
                <input type="hidden" name="status" value="DaNhapHoc">
                <button type="submit" class="btn btn-success" style="padding: 12px 24px; font-size: 15px;" onclick="return confirm('Xác nhận bạn sẽ nhập học vào trường <?= htmlspecialchars($admission['TenTruongTHPT']) ?>?')">
                    ✍️ Xác Nhận Nhập Học Ngay
                </button>
            </form>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
    <?php endif; ?>
</div>
