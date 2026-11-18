<?php
// Các ô nhập dùng chung cho addform.php và updateform.php.
// Cần sẵn: $v (mảng giá trị hiện tại), $thuonghieu, $nhomhuong, $dsnongdo, $nhangioitinh, $lathem (true khi thêm mới)
?>
<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label">Tên chai <span class="text-danger">*</span></label>
        <input type="text" class="form-control" name="txttenchai" maxlength="255" required
               value="<?php echo h($v["tenchai"]); ?>">
    </div>
    <div class="col-md-4">
        <label class="form-label">Trạng thái</label>
        <select class="form-select" name="opttrangthai">
            <option value="1" <?php echo $v["trangthai"] == 1 ? "selected" : ""; ?>>Đang bán</option>
            <option value="0" <?php echo $v["trangthai"] == 0 ? "selected" : ""; ?>>Ẩn</option>
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label">Thương hiệu <span class="text-danger">*</span></label>
        <select class="form-select" name="optthuonghieu" required>
            <option value="">-- Chọn --</option>
            <?php foreach ($thuonghieu as $t): ?>
                <option value="<?php echo $t["id"]; ?>" <?php echo $t["id"] == $v["thuonghieu_id"] ? "selected" : ""; ?>>
                    <?php echo h($t["tenthuonghieu"]); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Nhóm hương</label>
        <select class="form-select" name="optnhomhuong">
            <option value="0">-- Chưa phân nhóm --</option>
            <?php foreach ($nhomhuong as $n): ?>
                <option value="<?php echo $n["id"]; ?>" <?php echo $n["id"] == $v["nhomhuong_id"] ? "selected" : ""; ?>>
                    <?php echo h($n["tennhomhuong"]); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-2">
        <label class="form-label">Nồng độ</label>
        <select class="form-select" name="optnongdo">
            <option value="">--</option>
            <?php foreach ($dsnongdo as $nd): ?>
                <option value="<?php echo h($nd); ?>" <?php echo $nd == $v["nongdo"] ? "selected" : ""; ?>><?php echo h($nd); ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-2">
        <label class="form-label">Giới tính</label>
        <select class="form-select" name="optgioitinh">
            <?php foreach ($nhangioitinh as $ma => $ten): ?>
                <option value="<?php echo $ma; ?>" <?php echo $ma == $v["gioitinh"] ? "selected" : ""; ?>><?php echo $ten; ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label">Hương đầu</label>
        <input type="text" class="form-control" name="txthuongdau" maxlength="255" value="<?php echo h($v["huongdau"]); ?>">
    </div>
    <div class="col-md-4">
        <label class="form-label">Hương giữa</label>
        <input type="text" class="form-control" name="txthuonggiua" maxlength="255" value="<?php echo h($v["huonggiua"]); ?>">
    </div>
    <div class="col-md-4">
        <label class="form-label">Hương cuối</label>
        <input type="text" class="form-control" name="txthuongcuoi" maxlength="255" value="<?php echo h($v["huongcuoi"]); ?>">
    </div>

    <div class="col-12">
        <label class="form-label">Mô tả</label>
        <textarea class="form-control" name="txtmota" rows="4"><?php echo h($v["mota"]); ?></textarea>
    </div>

    <div class="col-md-4">
        <?php if ($lathem): ?>
            <label class="form-label">Dung tích chai (ml) <span class="text-danger">*</span></label>
            <input type="number" class="form-control" name="txtdungtichchai" step="0.1" min="0.1" required
                   value="<?php echo h($v["dungtichchai"]); ?>">
            <div class="form-text">Số ml còn lại sẽ bằng dung tích này. Về sau đổi bằng Nhập thêm hoặc Kiểm kê.</div>
        <?php else: ?>
            <label class="form-label">Tổng ml đã nhập</label>
            <input type="text" class="form-control" value="<?php echo ml($v["dungtichchai"]); ?> ml" disabled>
            <div class="form-text">Đổi số ml ở trang chi tiết (Nhập thêm, Kiểm kê).</div>
        <?php endif; ?>
    </div>
    <div class="col-md-4">
        <label class="form-label">Giá gốc nguyên chai (đ) <span class="text-danger">*</span></label>
        <input type="number" class="form-control" name="txtgiavon" step="1000" min="0" value="<?php echo h($v["giavon"]); ?>" required>
        <div class="form-text">Dùng niêm yết bán nguyên chai và tự động tính giá các mẫu chiết 2, 5, 10, 20ml.</div>
    </div>
    <div class="col-md-4">
        <label class="form-label">Ảnh chai</label>
        <input type="file" class="form-control" name="filehinhanh" accept="image/*">
        <?php if (!$lathem && $v["hinhanh"]): ?>
            <img src="../../<?php echo h($v["hinhanh"]); ?>" class="img-thumbnail mt-2" style="max-height:80px" alt="">
            <div class="form-text">Không chọn tệp mới thì giữ ảnh cũ.</div>
        <?php endif; ?>
    </div>
</div>
