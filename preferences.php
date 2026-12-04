<?php
require __DIR__ . '/includes/bootstrap.php';
require_login();

$pageTitle = 'Hồ sơ khẩu vị - FoodMatch';
$active    = 'preferences';
$extraScripts = ['preferences.js'];
require __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <h1 class="section-title mb-4">Hồ sơ khẩu vị & Sức khỏe</h1>
            
            <ul class="nav nav-tabs mb-4" id="prefTabs" role="tablist">
                <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#diet">Chế độ ăn</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#allergy">Dị ứng</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#health">Thể trạng</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#budget">Ngân sách</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#privacy">Quyền riêng tư</button></li>
            </ul>

            <div class="tab-content detail-card" id="prefTabsContent">
                <!-- TAB 1: CHẾ ĐỘ ĂN -->
                <div class="tab-pane fade show active" id="diet">
                    <h5 class="fw-bold mb-3">Khai báo chế độ ăn</h5>
                    <div class="row g-3">
                        <?php 
                        $diets = ['chay' => 'Ăn chay', 'thuan_chay' => 'Thuần chay (Vegan)', 'eat_clean' => 'Eat Clean', 'keto' => 'Keto', 'low_carb' => 'Low-carb'];
                        foreach($diets as $k => $v): ?>
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input pref-diet" type="checkbox" value="<?= $k ?>" id="diet_<?= $k ?>">
                                    <label class="form-check-label" for="diet_<?= $k ?>"><?= $v ?></label>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- TAB 2: DỊ ỨNG -->
                <div class="tab-pane fade" id="allergy">
                    <h5 class="fw-bold mb-3 text-danger">Dị ứng & Nguyên liệu kiêng</h5>
                    <p class="text-muted small">Chúng tôi sẽ loại bỏ các món ăn chứa các nguyên liệu này khỏi gợi ý.</p>
                    <div class="row g-3">
                        <?php 
                        $allergens = ['hai_san' => 'Hải sản', 'dau_phong' => 'Đậu phộng', 'sua' => 'Sữa', 'trung' => 'Trứng', 'gluten' => 'Gluten', 'dau_nanh' => 'Đậu nành'];
                        foreach($allergens as $k => $v): ?>
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input pref-allergy" type="checkbox" value="<?= $k ?>" id="allergy_<?= $k ?>">
                                    <label class="form-check-label" for="allergy_<?= $k ?>"><?= $v ?></label>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- TAB 3: THỂ TRẠNG (TÍNH BMI) -->
                <div class="tab-pane fade" id="health">
                    <h5 class="fw-bold mb-3">Thể trạng & Dinh dưỡng</h5>
                    <div class="row g-3">
                        <div class="col-md-6"><label>Chiều cao (cm)</label><input type="number" id="chieu_cao" class="form-control"></div>
                        <div class="col-md-6"><label>Cân nặng (kg)</label><input type="number" id="can_nang" class="form-control"></div>
                        <div class="col-md-6"><label>Tuổi</label><input type="number" id="tuoi" class="form-control"></div>
                        <div class="col-md-6">
                            <label>Giới tính</label>
                            <select id="gioi_tinh" class="form-select"><option value="nam">Nam</option><option value="nu">Nữ</option></select>
                        </div>
                        <div class="col-md-12">
                            <label>Mức độ vận động</label>
                            <select id="muc_do_van_dong" class="form-select">
                                <option value="it">Ít vận động (Văn phòng)</option>
                                <option value="vua">Vận động vừa (3-4 ngày/tuần)</option>
                                <option value="nhieu">Vận động nhiều (Thể thao)</option>
                            </select>
                        </div>
                    </div>
                    <div class="alert alert-info mt-3">
                        <i class="bi bi-calculator"></i> Chỉ số BMI dự kiến: <strong id="bmi_result">--</strong><br>
                        <i class="bi bi-fire"></i> Calo khuyến nghị/ngày (TDEE): <strong id="tdee_result">-- kcal</strong>
                    </div>
                </div>

                <!-- TAB 4: NGÂN SÁCH -->
                <div class="tab-pane fade" id="budget">
                    <h5 class="fw-bold mb-3">Ngân sách & Điều kiện nấu nướng</h5>
                    <div class="mb-3">
                        <label>Ngân sách bữa ăn</label>
                        <select id="ngan_sach" class="form-select">
                            <option value="thap">Tiết kiệm (Dưới 50k)</option>
                            <option value="vua">Vừa phải (50k - 150k)</option>
                            <option value="cao">Thoải mái (Trên 150k)</option>
                        </select>
                    </div>
                    <label>Thiết bị nấu nướng hiện có</label>
                    <div class="row g-2 mt-1">
                        <div class="col-md-4"><input type="checkbox" class="pref-equip" value="bep_thuong"> Bếp thường</div>
                        <div class="col-md-4"><input type="checkbox" class="pref-equip" value="noi_chien_khong_dau"> Nồi chiên không dầu</div>
                        <div class="col-md-4"><input type="checkbox" class="pref-equip" value="lo_vi_song"> Lò vi sóng</div>
                    </div>
                </div>

                <!-- TAB 5: QUYỀN RIÊNG TƯ -->
                <div class="tab-pane fade" id="privacy">
                    <h5 class="fw-bold mb-3">Quyền riêng tư & Cá nhân hóa</h5>
                    <div class="form-check form-switch fs-5">
                        <input class="form-check-input" type="checkbox" id="cho_phep_ca_nhan_hoa" checked>
                        <label class="form-check-label" for="cho_phep_ca_nhan_hoa">Cho phép AI sử dụng dữ liệu để cá nhân hóa gợi ý</label>
                    </div>
                </div>
            </div>

            <button type="button" id="save-preferences" class="btn btn-primary w-100 mt-4 py-3 fw-bold">
                <i class="bi bi-save"></i> LƯU TOÀN BỘ HỒ SƠ
            </button>
            <div id="message" class="mt-3"></div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>