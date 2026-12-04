document.addEventListener("DOMContentLoaded", function() {
    let answers = { bua: '', vi: '', gia: '' };
    let currentStep = 1;

    document.querySelectorAll('.btn-suggest').forEach(btn => {
        btn.addEventListener('click', function() {
            answers[this.dataset.key] = this.dataset.val;
            currentStep++;
            
            if (currentStep <= 3) {
                document.getElementById(`step-${currentStep - 1}`).classList.add('d-none');
                document.getElementById(`step-${currentStep}`).classList.remove('d-none');
            } else {
                document.getElementById('step-3').classList.add('d-none');
                document.getElementById('step-result').classList.remove('d-none');
                fetchSuggestions();
            }
        });
    });

    async function fetchSuggestions() {
        const list = document.getElementById('result-list');
        list.innerHTML = '<div class="text-center w-100"><div class="spinner-border text-success"></div></div>';
        
        try {
            const res = await fetch(window.FM.base + '/api/quick_suggest.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(answers)
            });
            const data = await res.json();
            
            if (data.foods && data.foods.length > 0) {
                list.innerHTML = data.foods.map(f => `
                    <div class="col-md-6">
                        <div class="card h-100 shadow-sm">
                            <img src="${f.image}" class="card-img-top" style="height:150px; object-fit:cover;">
                            <div class="card-body">
                                <h6 class="fw-bold">${f.ten}</h6>
                                <p class="small text-muted mb-2">${f.ly_do}</p>
                                <a href="food_detail.php?id=${f.id}" class="btn btn-sm btn-outline-success w-100">Xem món</a>
                            </div>
                        </div>
                    </div>
                `).join('');
            } else {
                list.innerHTML = '<div class="alert alert-warning w-100">Rất tiếc, không tìm thấy món nào phù hợp với tiêu chí này.</div>';
            }
        } catch(e) {
            list.innerHTML = '<div class="alert alert-danger w-100">Lỗi kết nối máy chủ.</div>';
        }
    }
});