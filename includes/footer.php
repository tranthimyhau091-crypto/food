<?php $extraScripts = $extraScripts ?? []; ?>

<!-- CHATBOT FOODMATCH -->
<div class="chatbot-container">
    <button type="button" class="chatbot-toggle" id="chatbot-toggle" aria-label="Mở trợ lý FoodMatch">
        <i class="bi bi-chat-dots-fill"></i>
    </button>

    <div class="chatbot-box" id="chatbot-box">
        <div class="chatbot-header">
            <div>
                <h5><i class="bi bi-robot me-2"></i>FoodMatch Assistant</h5>
                <small>Trợ lý ẩm thực của bạn</small>
            </div>
            <button type="button" class="chatbot-close" id="chatbot-close" aria-label="Đóng chatbot">&times;</button>
        </div>

        <div class="chatbot-messages" id="chatbot-messages"></div>

        <div class="chatbot-input-area">
            <input type="text" id="chatbot-input" placeholder="Nhập câu hỏi của bạn..."
                   maxlength="500" autocomplete="off">
            <button type="button" id="chatbot-send" aria-label="Gửi tin nhắn">
                <i class="bi bi-send-fill"></i>
            </button>
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer class="site-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <a class="footer-brand" href="<?= e(url('index.php')) ?>">
                    <i class="bi bi-leaf-fill me-2"></i>FoodMatch
                </a>
                <p class="mt-3">
                    Khám phá món ngon, tìm kiếm hương vị và lựa chọn món ăn phù hợp với sở thích của bạn.
                </p>
            </div>

            <div class="col-6 col-lg-3">
                <h6>Khám phá</h6>
                <a href="<?= e(url('index.php')) ?>">Trang chủ</a>
                <a href="<?= e(url('foods.php')) ?>">Danh sách món ăn</a>
                <a href="<?= e(url('preferences.php')) ?>">Sở thích</a>
            </div>

            <div class="col-6 col-lg-4">
                <h6>FoodMatch</h6>
                <p>Ẩm thực theo sở thích của bạn.</p>
            </div>
        </div>

        <div class="footer-bottom mt-4 pt-3">
            <p class="mb-0">© <?= date('Y') ?> FoodMatch. All rights reserved.</p>
        </div>
    </div>
</footer>

<script>
    window.FM = {
        base: <?= json_encode(rtrim(config('base_url', ''), '/')) ?>,
        csrf: <?= json_encode(csrf_token()) ?>
    };
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(asset('js/script.js')) ?>"></script>
<script src="<?= e(asset('js/chatbot.js')) ?>"></script>
<?php foreach ($extraScripts as $script): ?>
    <script src="<?= e(asset('js/' . $script)) ?>"></script>
<?php endforeach; ?>

</body>
</html>
