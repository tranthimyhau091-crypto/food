document.addEventListener("DOMContentLoaded", async function() {
    let currentStepIndex = 0;
    let timerInterval = null;
    let timeRemaining = 0;
    let isTimerRunning = false;
    let wakeLock = null;

    const stepContainer = document.getElementById('step-container');
    const stepText = document.getElementById('step-text');
    const stepIndicator = document.getElementById('step-indicator');
    const progressBar = document.getElementById('progress-bar');
    const timerContainer = document.getElementById('timer-container');
    const timerDisplay = document.getElementById('timer-display');
    const btnPrev = document.getElementById('btn-prev');
    const btnNext = document.getElementById('btn-next');
    const btnTimerToggle = document.getElementById('btn-timer-toggle');

    // 1. Xin quyền giữ sáng màn hình (Wake Lock API)
    async function requestWakeLock() {
        try {
            if ('wakeLock' in navigator) {
                wakeLock = await navigator.wakeLock.request('screen');
                console.log('Màn hình sẽ không bị tắt trong quá trình nấu.');
            }
        } catch (err) {
            console.log('Trình duyệt không hỗ trợ giữ sáng màn hình.');
        }
    }
    requestWakeLock();

    // 2. Hàm render từng bước
    function renderStep() {
        const step = steps[currentStepIndex];
        stepText.textContent = step.noi_dung || "Không có nội dung";
        stepIndicator.textContent = `Bước ${currentStepIndex + 1} / ${steps.length}`;
        
        // Hiệu ứng chữ hiện ra mượt
        stepContainer.classList.remove('fade-in');
        void stepContainer.offsetWidth; // Trigger reflow
        stepContainer.classList.add('fade-in');

        // Cập nhật thanh tiến trình
        const percent = (currentStepIndex / steps.length) * 100;
        progressBar.style.width = `${percent}%`;

        // Xử lý nút Lùi / Tiếp
        btnPrev.disabled = currentStepIndex === 0;
        if (currentStepIndex === steps.length - 1) {
            btnNext.innerHTML = 'Hoàn thành <i class="bi bi-check-circle-fill"></i>';
            btnNext.classList.replace('btn-primary', 'btn-success');
        } else {
            btnNext.innerHTML = 'Tiếp tục <i class="bi bi-chevron-right"></i>';
            btnNext.classList.replace('btn-success', 'btn-primary');
        }

        // Reset đồng hồ đếm ngược
        clearInterval(timerInterval);
        isTimerRunning = false;
        timerDisplay.classList.remove('text-danger');
        
        const timeInMinutes = parseInt(step.thoi_gian_phut) || 0;
        if (timeInMinutes > 0) {
            timeRemaining = timeInMinutes * 60;
            updateTimerDisplay();
            timerContainer.classList.remove('d-none');
            btnTimerToggle.innerHTML = '<i class="bi bi-play-fill"></i> Bắt đầu đếm';
            btnTimerToggle.classList.replace('btn-danger', 'btn-warning');
        } else {
            timerContainer.classList.add('d-none');
        }
    }

    // 3. Hàm cập nhật đồng hồ hiển thị
    function updateTimerDisplay() {
        const m = Math.floor(timeRemaining / 60).toString().padStart(2, '0');
        const s = (timeRemaining % 60).toString().padStart(2, '0');
        timerDisplay.textContent = `${m}:${s}`;
    }

    // 4. Sự kiện Bật/Tắt bộ đếm
    btnTimerToggle.addEventListener('click', function() {
        if (isTimerRunning) {
            clearInterval(timerInterval);
            this.innerHTML = '<i class="bi bi-play-fill"></i> Tiếp tục';
            this.classList.replace('btn-danger', 'btn-warning');
        } else {
            timerInterval = setInterval(() => {
                if (timeRemaining > 0) {
                    timeRemaining--;
                    updateTimerDisplay();
                } else {
                    clearInterval(timerInterval);
                    timerDisplay.classList.add('text-danger');
                    this.innerHTML = '<i class="bi bi-arrow-counterclockwise"></i> Đặt lại';
                    this.classList.replace('btn-warning', 'btn-danger');
                    isTimerRunning = false;
                    
                    // Rung điện thoại (nếu có hỗ trợ)
                    if (navigator.vibrate) navigator.vibrate([500, 500, 500]);
                    alert("⏰ Hết giờ! Bạn hãy kiểm tra món ăn nhé.");
                }
            }, 1000);
            this.innerHTML = '<i class="bi bi-pause-fill"></i> Tạm dừng';
            this.classList.replace('btn-warning', 'btn-danger');
            timerDisplay.classList.remove('text-danger');
        }
        isTimerRunning = !isTimerRunning;
    });

    // 5. Nút Lùi
    btnPrev.addEventListener('click', function() {
        if (currentStepIndex > 0) {
            currentStepIndex--;
            renderStep();
        }
    });

    // 6. Nút Tiếp tục / Hoàn thành
    btnNext.addEventListener('click', function() {
        if (currentStepIndex < steps.length - 1) {
            currentStepIndex++;
            renderStep();
        } else {
            if (confirm("Chúc mừng bạn đã hoàn thành món ăn! Quay lại trang chi tiết nhé?")) {
                window.location.href = "food_detail.php?id=" + new URLSearchParams(window.location.search).get('id');
            }
        }
    });

    // Khởi chạy bước đầu tiên
    renderStep();
});