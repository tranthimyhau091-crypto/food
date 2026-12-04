<?php
require __DIR__ . '/includes/bootstrap.php';

$stmt = db()->query("SELECT * FROM quan_an WHERE trang_thai = 'dang_hoat_dong'");
$restaurants = $stmt->fetchAll();

$pageTitle = 'Bản đồ quán ăn - FoodMatch';
$active    = 'restaurants';
require __DIR__ . '/includes/header.php';
?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<style>
    #map { height: 600px; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
    .leaflet-popup-content { width: 250px !important; margin: 10px; }
    .popup-img { width: 100%; height: 120px; object-fit: cover; border-radius: 8px; margin-bottom: 10px; }
</style>

<div class="container py-5">
    <h2 class="section-title mb-4">Khám phá quán ăn quanh đây</h2>
    <div class="row g-4">
        <div class="col-lg-4" style="max-height: 600px; overflow-y: auto;">
            <div class="input-group mb-3">
                <input type="text" id="global-search" class="form-control" placeholder="Tìm quán bất kỳ (VD: Bánh xèo Bà Dưỡng)...">
                <button class="btn btn-primary" id="btn-global-search" type="button"><i class="bi bi-search"></i></button>
            </div>
            <input type="text" id="search-box" class="form-control mb-3" placeholder="Lọc danh sách quán bên dưới...">
            <div id="restaurant-list">
                <?php foreach ($restaurants as $r): ?>
                    <?php
                    // SỬA: chỉ dùng ma_quan_an, bỏ fallback 'id' không tồn tại
                    $rid = (int)($r['ma_quan_an'] ?? 0);
                    // SỬA: xử lý giờ NULL an toàn
                    $gioMo  = !empty($r['gio_mo_cua'])   ? date('H:i', strtotime($r['gio_mo_cua']))   : '—';
                    $gioDong = !empty($r['gio_dong_cua']) ? date('H:i', strtotime($r['gio_dong_cua'])) : '—';
                    ?>
                    <div class="card mb-3 restaurant-item shadow-sm"
                         style="cursor: pointer;"
                         data-id="<?= $rid ?>"
                         data-name="<?= mb_strtolower(e($r['ten'] ?? '')) ?>">
                        <div class="card-body">
                            <h6 class="fw-bold mb-1"><?= e($r['ten'] ?? '') ?></h6>
                            <p class="small text-muted mb-2"><i class="bi bi-geo-alt-fill text-danger"></i> <?= e($r['dia_chi'] ?? '') ?></p>
                            <p class="small mb-0"><i class="bi bi-clock"></i> <?= $gioMo ?> - <?= $gioDong ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="col-lg-8">
            <div id="map"></div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    var map = L.map('map').setView([16.047079, 108.206230], 5);
    L.tileLayer('https://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
        maxZoom: 20,
        subdomains: ['mt0','mt1','mt2','mt3'],
        attribution: '&copy; Google Maps'
    }).addTo(map);

    var restaurants = <?= json_encode($restaurants) ?>;
    var markers = {};
    var bounds = L.latLngBounds();
    var baseUrl = (window.FM && window.FM.base) ? String(window.FM.base).replace(/\/+$/, '') : '';

    function getRestaurantImage(r) {
        var defaultImg = 'https://placehold.co/600x400/e9efe8/244b3b?text=FoodMatch';
        if (!r.anh_dai_dien) return defaultImg;
        if (r.anh_dai_dien.startsWith('http://') || r.anh_dai_dien.startsWith('https://')) return r.anh_dai_dien;
        return (baseUrl ? baseUrl + '/' : '') + 'assets/images/' + r.anh_dai_dien.replace(/^\/+/, '');
    }

    function buildPopup(r, distanceText) {
        // SỬA: chỉ dùng ma_quan_an
        var rid = r.ma_quan_an ?? '';
        var gmapsUrl = `https://www.google.com/maps/dir/?api=1&destination=${r.vi_do},${r.kinh_do}`;
        var img = getRestaurantImage(r);
        var ratingHtml = (r.diem_trung_binh !== undefined && r.diem_trung_binh !== null)
            ? `<p class="mb-1" style="font-size:12px;">⭐ ${r.diem_trung_binh} / 5</p>`
            : '';
        return `
            <img src="${img}" class="popup-img" onerror="this.src='https://placehold.co/600x400/e9efe8/244b3b?text=FoodMatch'">
            <h6 class="mb-1 text-primary fw-bold">${r.ten}</h6>
            <p class="small mb-1">${r.dia_chi}</p>
            ${ratingHtml}
            ${distanceText ? `<p class="text-danger small fw-bold mb-2"><i class="bi bi-geo-alt"></i> Cách bạn ${distanceText} km</p>` : ''}
            <button onclick="saveFavorite(${rid})" class="btn btn-sm btn-outline-danger w-100 mb-1"><i class="bi bi-heart"></i> Lưu quán</button>
            <a href="${gmapsUrl}" target="_blank" class="btn btn-sm btn-success w-100 text-white fw-bold">Chỉ đường</a>
        `;
    }

    restaurants.forEach(function(r) {
        if (!r.vi_do || !r.kinh_do) return;
        var rid = String(r.ma_quan_an ?? '');
        var marker = L.marker([r.vi_do, r.kinh_do]).addTo(map).bindPopup(buildPopup(r, null));
        if (rid) markers[rid] = marker;
        bounds.extend([r.vi_do, r.kinh_do]);
    });

    if (bounds.isValid()) map.fitBounds(bounds, { padding: [50, 50], maxZoom: 14 });

    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            var userLat = position.coords.latitude;
            var userLng = position.coords.longitude;
            L.marker([userLat, userLng]).addTo(map).bindPopup("<b>Vị trí của bạn</b>").openPopup();
            map.setView([userLat, userLng], 14);

            restaurants.forEach(function(r) {
                if (!r.vi_do || !r.kinh_do) return;
                var rid = String(r.ma_quan_an ?? '');
                var R = 6371;
                var dLat = (r.vi_do - userLat) * Math.PI / 180;
                var dLon = (r.kinh_do - userLng) * Math.PI / 180;
                var a = Math.sin(dLat/2)*Math.sin(dLat/2)
                      + Math.cos(userLat*Math.PI/180)*Math.cos(r.vi_do*Math.PI/180)
                      * Math.sin(dLon/2)*Math.sin(dLon/2);
                var distance = (R*2*Math.atan2(Math.sqrt(a), Math.sqrt(1-a))).toFixed(1);
                if (markers[rid]) markers[rid].setPopupContent(buildPopup(r, distance));
            });
        }, function(err) { console.warn("Không lấy được vị trí GPS:", err.message); });
    }

    var searchMarker = null;
    function searchGlobalLocation() {
        var query = document.getElementById('global-search').value.trim();
        if (!query) return;
        fetch(`${baseUrl}/api/geocode.php?q=${encodeURIComponent(query)}`)
            .then(r => r.ok ? r.json() : Promise.reject('HTTP ' + r.status))
            .then(data => {
                if (Array.isArray(data) && data.length > 0) {
                    var lat = data[0].lat, lon = data[0].lon, displayName = data[0].display_name;
                    map.flyTo([lat, lon], 16, { duration: 2 });
                    if (searchMarker) map.removeLayer(searchMarker);
                    var redIcon = L.icon({
                        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
                        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                        iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
                    });
                    searchMarker = L.marker([lat, lon], { icon: redIcon }).addTo(map)
                        .bindPopup(`<b>${query}</b><br><small>${displayName}</small>`).openPopup();
                } else {
                    alert("Không tìm thấy địa điểm này trên bản đồ!");
                }
            })
            .catch(err => { console.error(err); alert("Lỗi kết nối đến máy chủ tìm kiếm."); });
    }

    document.getElementById('btn-global-search').addEventListener('click', searchGlobalLocation);
    document.getElementById('global-search').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') { e.preventDefault(); searchGlobalLocation(); }
    });

    document.getElementById('search-box').addEventListener('input', function(e) {
        var val = e.target.value.toLowerCase();
        document.querySelectorAll('.restaurant-item').forEach(el => {
            el.style.display = el.dataset.name.includes(val) ? 'block' : 'none';
        });
    });

    document.querySelectorAll('.restaurant-item').forEach(el => {
        el.addEventListener('click', function() {
            var id = String(this.dataset.id || '');
            if (markers[id]) {
                map.flyTo(markers[id].getLatLng(), 16, { duration: 1.5 });
                markers[id].openPopup();
            }
        });
    });
});

async function saveFavorite(id) {
    if (!window.FM || !window.FM.csrf) { alert('Vui lòng đăng nhập để lưu quán!'); return; }
    var baseUrl = String(window.FM.base || '').replace(/\/+$/, '');
    try {
        const res = await fetch(baseUrl + '/api/toggle_favorite_restaurant.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': window.FM.csrf },
            body: JSON.stringify({ ma_quan_an: id })
        });
        const data = await res.json();
        alert(data.message);
    } catch (e) {
        console.error('Lỗi lưu quán yêu thích:', e);
        alert('Lỗi kết nối khi lưu quán.');
    }
}
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>