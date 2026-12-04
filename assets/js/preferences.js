(function () {
    const api = window.FM.base + "/api/preferences.php";
    const messageBox = document.getElementById("message");

    function showMessage(text, ok) {
        messageBox.textContent = text;
        messageBox.className = "alert mt-3 " + (ok ? "alert-success" : "alert-danger");
    }

    // Tính BMI & TDEE tự động
    function calculateHealth() {
        const h = parseFloat(document.getElementById("chieu_cao").value) / 100; // m
        const w = parseFloat(document.getElementById("can_nang").value);
        const age = parseInt(document.getElementById("tuoi").value, 10);
        const gender = document.getElementById("gioi_tinh").value;
        const act = document.getElementById("muc_do_van_dong").value;

        if (h > 0 && w > 0) {
            // Tính BMI
            const bmi = w / (h * h);
            document.getElementById("bmi_result").textContent = bmi.toFixed(1);

            // Tính TDEE (Công thức Mifflin-St Jeor)
            if (age > 0) {
                let bmr = (10 * w) + (6.25 * parseFloat(document.getElementById("chieu_cao").value)) - (5 * age);
                bmr = (gender === "nam") ? bmr + 5 : bmr - 161;

                let factor = 1.2;
                if (act === "vua") factor = 1.55;
                if (act === "nhieu") factor = 1.725;

                const tdee = Math.round(bmr * factor);
                document.getElementById("tdee_result").textContent = tdee + " kcal";
            }
        }
    }

    ["chieu_cao", "can_nang", "tuoi", "gioi_tinh", "muc_do_van_dong"].forEach(id => {
        document.getElementById(id).addEventListener("input", calculateHealth);
    });

    // Load dữ liệu
    async function loadPreferences() {
        try {
            const response = await fetch(api, { credentials: "same-origin" });
            if (!response.ok) return;
            const data = await response.json();

            if (!data || !data.ma_nguoi_dung) return; // Chưa có data

            // Điền Checkbox Chế độ ăn
            if (data.che_do_an) data.che_do_an.forEach(val => {
                const el = document.querySelector(`.pref-diet[value="${val}"]`);
                if (el) el.checked = true;
            });

            // Điền Checkbox Dị ứng
            if (data.di_ung) data.di_ung.forEach(val => {
                const el = document.querySelector(`.pref-allergy[value="${val}"]`);
                if (el) el.checked = true;
            });

            // Thiết bị
            if (data.thiet_bi_nau) data.thiet_bi_nau.forEach(val => {
                const el = document.querySelector(`.pref-equip[value="${val}"]`);
                if (el) el.checked = true;
            });

            // Input text/number
            if (data.chieu_cao) document.getElementById("chieu_cao").value = data.chieu_cao;
            if (data.can_nang) document.getElementById("can_nang").value = data.can_nang;
            if (data.tuoi) document.getElementById("tuoi").value = data.tuoi;
            if (data.gioi_tinh) document.getElementById("gioi_tinh").value = data.gioi_tinh;
            if (data.muc_do_van_dong) document.getElementById("muc_do_van_dong").value = data.muc_do_van_dong;
            if (data.ngan_sach) document.getElementById("ngan_sach").value = data.ngan_sach;

            document.getElementById("cho_phep_ca_nhan_hoa").checked = (data.cho_phep_ca_nhan_hoa == 1);
            calculateHealth();

        } catch (error) {
            console.error(error);
        }
    }

    // Lưu dữ liệu
    async function savePreferences() {
        // Lấy giá trị các checkbox
        const getChecks = (cls) => Array.from(document.querySelectorAll('.' + cls + ':checked')).map(box => box.value);
        const rawTdee = document.getElementById("tdee_result").textContent.replace(" kcal", "").trim();
        const tdeeVal = /^\d+$/.test(rawTdee) ? parseInt(rawTdee, 10) : null;

        const payload = {
            che_do_an: getChecks('pref-diet'),
            di_ung: getChecks('pref-allergy'),
            thiet_bi_nau: getChecks('pref-equip'),
            chieu_cao: document.getElementById("chieu_cao").value,
            can_nang: document.getElementById("can_nang").value,
            tuoi: document.getElementById("tuoi").value,
            gioi_tinh: document.getElementById("gioi_tinh").value,
            muc_do_van_dong: document.getElementById("muc_do_van_dong").value,
            ngan_sach: document.getElementById("ngan_sach").value,
            cho_phep_ca_nhan_hoa: document.getElementById("cho_phep_ca_nhan_hoa").checked ? 1 : 0,
            muc_tieu_calo: tdeeVal
        };

        try {
            const response = await fetch(api, {
                method: "POST",
                headers: { "Content-Type": "application/json", "X-CSRF-Token": window.FM.csrf },
                body: JSON.stringify(payload)
            });
            const result = await response.json();
            showMessage(result.message || "Đã xảy ra lỗi.", response.ok);
        } catch (error) {
            showMessage("Không kết nối được với máy chủ.", false);
        }
    }

    document.getElementById("save-preferences").addEventListener("click", savePreferences);
    loadPreferences();
})();