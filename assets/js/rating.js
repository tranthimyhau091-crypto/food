// Trang chi tiết món ăn: gửi đánh giá qua api/ratings.php
(function () {
    const button = document.getElementById("rating-submit");
    if (!button) return;

    const message = document.getElementById("ratingMessage");

    button.addEventListener("click", async function () {
        const rating = Number(document.getElementById("rating").value);
        const foodId = Number(button.dataset.foodId);

        message.textContent = "Đang gửi đánh giá...";
        message.className = "mt-3 text-muted";

        try {
            const response = await fetch(window.FM.base + "/api/ratings.php", {
                method: "POST",
                credentials: "same-origin",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-Token": window.FM.csrf
                },
                body: JSON.stringify({ food_id: foodId, rating: rating })
            });

            const result = await response.json();

            message.textContent = result.message ||
                (response.ok ? "Đánh giá thành công!" : "Không thể gửi đánh giá.");
            message.className = response.ok ? "alert alert-success mt-3" : "alert alert-danger mt-3";
        } catch (error) {
            console.error("Lỗi gửi đánh giá:", error);
            message.textContent = "Không kết nối được với máy chủ. Vui lòng thử lại.";
            message.className = "alert alert-danger mt-3";
        }
    });
})();
