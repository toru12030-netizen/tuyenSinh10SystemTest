<div class="card">
    <div class="card-header">
        <h3 class="card-title">🎯 Đăng Ký & Điều Chỉnh Nguyện Vọng Tuyển Sinh Lớp 10</h3>
    </div>
    <p style="color: #64748b; font-size: 14px; margin-bottom: 24px;">
        * Thí sinh được phép đăng ký tối đa <strong>3 nguyện vọng (NV1, NV2, NV3)</strong> vào các trường THPT công lập. Ba nguyện vọng phải chọn 3 trường khác nhau.
    </p>

    <form action="index.php?controller=thisinh&action=savePreferences" method="POST" id="formWishes">
        <?php
        $nvMap = [];
        foreach ($wishes as $w) {
            $nvMap[$w['ThuTuNguyenVong']] = $w['MaTruong'];
        }
        ?>

        <div class="form-group" style="background: #f8fafc; padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0; margin-bottom: 20px;">
            <label class="form-label" style="font-size: 16px; color: var(--primary);">
                ⭐ Nguyện Vọng 1 (Ưu tiên cao nhất) (*)
            </label>
            <select name="nv1" id="selectNV1" class="form-control" required style="font-size: 15px; font-weight: 600;">
                <option value="">-- Chọn trường THPT cho NV1 --</option>
                <?php foreach ($schools as $s): ?>
                <option value="<?= $s['MaDonVi'] ?>" <?= (($nvMap[1] ?? '') === $s['MaDonVi']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($s['TenDonVi']) ?> (<?= $s['KhuVuc'] ?>)
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group" style="background: #f8fafc; padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0; margin-bottom: 20px;">
            <label class="form-label" style="font-size: 16px; color: var(--warning);">
                ⭐ Nguyện Vọng 2 (*)
            </label>
            <select name="nv2" id="selectNV2" class="form-control" required style="font-size: 15px; font-weight: 600;">
                <option value="">-- Chọn trường THPT cho NV2 --</option>
                <?php foreach ($schools as $s): ?>
                <option value="<?= $s['MaDonVi'] ?>" <?= (($nvMap[2] ?? '') === $s['MaDonVi']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($s['TenDonVi']) ?> (<?= $s['KhuVuc'] ?>)
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group" style="background: #f8fafc; padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0; margin-bottom: 24px;">
            <label class="form-label" style="font-size: 16px; color: var(--danger);">
                ⭐ Nguyện Vọng 3 (*)
            </label>
            <select name="nv3" id="selectNV3" class="form-control" required style="font-size: 15px; font-weight: 600;">
                <option value="">-- Chọn trường THPT cho NV3 --</option>
                <?php foreach ($schools as $s): ?>
                <option value="<?= $s['MaDonVi'] ?>" <?= (($nvMap[3] ?? '') === $s['MaDonVi']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($s['TenDonVi']) ?> (<?= $s['KhuVuc'] ?>)
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 12px;">
            <a href="index.php?controller=thisinh&action=index" class="btn btn-outline">Quay lại</a>
            <button type="submit" class="btn btn-primary" style="padding: 12px 28px; font-size: 15px;">
                💾 Lưu Đăng Ký Nguyện Vọng
            </button>
        </div>
    </form>
</div>

<script>
document.getElementById('formWishes').addEventListener('submit', function(e) {
    const nv1 = document.getElementById('selectNV1').value;
    const nv2 = document.getElementById('selectNV2').value;
    const nv3 = document.getElementById('selectNV3').value;

    if (nv1 === nv2 || nv1 === nv3 || nv2 === nv3) {
        e.preventDefault();
        alert('Lỗi: Ba nguyện vọng không được chọn cùng một trường THPT. Vui lòng chọn lại các trường khác nhau!');
    }
});
</script>
