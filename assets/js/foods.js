document.addEventListener("DOMContentLoaded", function () {
    const foodList = document.getElementById('food-list-container');
    const searchInput = document.getElementById('search-input');
    const suggestBox = document.getElementById('search-suggestions');
    const sortSelect = document.getElementById('sort-select');
    
    // Các phần tử filter
    const filterVung = document.getElementById('filter-vung-mien');
    const filterLoai = document.getElementById('filter-loai-mon');
    const filterKho  = document.getElementById('filter-do-kho');
    
    let currentPage = 1;

    // Hàm load món ăn
    async function loadFoods(page = 1) {
        currentPage = page;
        foodList.innerHTML = '<div class="text-center py-5"><div class="spinner-border text-success"></div></div>';

        const params = new URLSearchParams({
            search: searchInput.value.trim(),
            vung_mien: filterVung.value,
            loai_mon: filterLoai.value,
            do_kho: filterKho.value,
            sort: sortSelect.value,
            page: page
        });

        try {
            const res = await fetch(window.FM.base + '/api/get_foods.php?' + params.toString());
            const data = await res.json();

            if (!data.success) throw new Error(data.message);

            renderFoods(data.foods);
            renderPagination(data.page, data.totalPages);
            document.getElementById('result-count').innerText = data.total + ' món ăn';

        } catch (error) {
            foodList.innerHTML = '<div class="alert alert-danger">Lỗi tải dữ liệu.</div>';
        }
    }

    // Render HTML cho danh sách
    function renderFoods(foods) {
        if (foods.length === 0) {
            foodList.innerHTML = `
                <div class="empty-state">
                    <h5>Không tìm thấy món ăn phù hợp</h5>
                    <p>Thử thay đổi từ khóa hoặc bộ lọc.</p>
                </div>`;
            return;
        }

        let html = '<div class="row g-4">';
        foods.forEach(food => {
            html += `
                <div class="col-xl-4 col-md-6">
                    <div class="food-card">
                        <div class="food-image-wrap">
                            <img src="${food.image}" alt="${food.ten}">
                        </div>
                        <div class="card-body">
                            <h5 class="mt-2">${food.ten}</h5>
                            <p class="text-muted small mb-2">${food.short_desc}</p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <span class="badge bg-success">${food.calo ? food.calo + ' kcal' : 'N/A'}</span>
                                <span class="text-warning">★ ${food.rating} (${food.luot_xem} xem)</span>
                            </div>
                            <a href="food_detail.php?id=${food.id}" class="btn btn-outline-success w-100 mt-3">Xem chi tiết</a>
                        </div>
                    </div>
                </div>`;
        });
        html += '</div>';
        foodList.innerHTML = html;
    }

    // Render Phân trang
    function renderPagination(page, totalPages) {
        const pag = document.getElementById('pagination-container');
        if (totalPages <= 1) { pag.innerHTML = ''; return; }

        let html = '<ul class="pagination justify-content-center">';
        for (let i = 1; i <= totalPages; i++) {
            html += `<li class="page-item ${i === page ? 'active' : ''}">
                        <button class="page-link" onclick="window.changePage(${i})">${i}</button>
                     </li>`;
        }
        html += '</ul>';
        pag.innerHTML = html;
    }

    window.changePage = function(page) {
        loadFoods(page);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    };

    // Gắn sự kiện cho Bộ lọc
    [filterVung, filterLoai, filterKho, sortSelect].forEach(el => {
        el.addEventListener('change', () => loadFoods(1));
    });

    // Xử lý Search và Autocomplete (Debounce)
    let timeout = null;
    searchInput.addEventListener('input', function() {
        clearTimeout(timeout);
        const val = this.value.trim();
        
        if (val.length < 2) { suggestBox.innerHTML = ''; return; }

        // Gợi ý
        timeout = setTimeout(async () => {
            const res = await fetch(window.FM.base + '/api/search_suggest.php?q=' + encodeURIComponent(val));
            const items = await res.json();
            suggestBox.innerHTML = items.map(t => `<div class="p-2 border-bottom bg-white cursor-pointer suggest-item" style="cursor:pointer">${t}</div>`).join('');
            
            document.querySelectorAll('.suggest-item').forEach(item => {
                item.addEventListener('click', function() {
                    searchInput.value = this.innerText;
                    suggestBox.innerHTML = '';
                    loadFoods(1);
                });
            });
        }, 300);

        // Gọi tìm kiếm chính
        timeout = setTimeout(() => {
            suggestBox.innerHTML = '';
            loadFoods(1);
        }, 600);
    });

    // Khởi chạy lần đầu
    loadFoods(1);
});