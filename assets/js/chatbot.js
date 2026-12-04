document.addEventListener("DOMContentLoaded", function () {
    const toggleButton = document.getElementById("chatbot-toggle");
    const closeButton = document.getElementById("chatbot-close");
    const chatbotBox = document.getElementById("chatbot-box");
    const sendButton = document.getElementById("chatbot-send");
    const messageInput = document.getElementById("chatbot-input");
    const messagesContainer = document.getElementById("chatbot-messages");

    // Kiểm tra các thành phần chatbot có tồn tại không
    if (!toggleButton || !closeButton || !chatbotBox || !sendButton || !messageInput || !messagesContainer) {
        return;
    }

    // 1. Mở chatbot
    toggleButton.addEventListener("click", function () {
        chatbotBox.classList.add("active");
        toggleButton.style.display = "none";
        messageInput.focus();
    });

    // 2. Đóng chatbot
    closeButton.addEventListener("click", function () {
        chatbotBox.classList.remove("active");
        toggleButton.style.display = "block";
    });

    // Hàm hiển thị tin nhắn chữ
    function addMessage(text, type) {
        const message = document.createElement("div");
        message.className = "chat-message " + type;
        message.textContent = text;
        messagesContainer.appendChild(message);
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    // Hiển thị thông tin món ăn
    function addFoodCard(food) {
        const card = document.createElement("div");
        card.className = "chatbot-food";

        // --- HIỂN THỊ ẢNH MÓN ĂN ---
        if (food.image) {
            const img = document.createElement("img");
            img.src = food.image;
            img.alt = food.name || "Món ăn";
            img.style.width = "100%";
            img.style.height = "120px";
            img.style.objectFit = "cover";
            img.style.borderRadius = "8px";
            img.style.marginBottom = "8px";
            card.appendChild(img);
        }
        // ---------------------------

        function addLine(label, value) {
            if (value === null || value === undefined || value === "") {
                return;
            }

            const line = document.createElement("p");
            line.style.margin = "4px 0";

            const strong = document.createElement("strong");
            strong.textContent = label + ": ";

            const span = document.createElement("span");
            span.textContent = String(value);

            line.appendChild(strong);
            line.appendChild(span);
            card.appendChild(line);
        }

        const name = document.createElement("strong");
        name.textContent = food.name || "Món ăn";
        name.style.display = "block";
        name.style.fontSize = "15px";
        name.style.marginBottom = "5px";
        name.style.color = "#244b3b";
        card.appendChild(name);

        addLine("Mô tả", food.description ? (food.description.length > 80 ? food.description.substring(0, 80) + "..." : food.description) : "");
        addLine("Độ khó", food.difficulty);
        addLine("Thời gian nấu", food.cooking_time ? food.cooking_time + " phút" : "");

        // Nếu có calo thì thêm vào
        if (food.calo && food.calo !== "N/A") {
            addLine("Calo", food.calo + " kcal");
        }

        messagesContainer.appendChild(card);
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    // Hàm gửi tin nhắn lên Server
    async function sendMessage() {
        const message = messageInput.value.trim();
        if (!message) return;

        addMessage(message, "user-message");
        messageInput.value = "";
        sendButton.disabled = true;

        const loading = document.createElement("div");
        loading.className = "chat-message bot-message";
        loading.textContent = "FoodMatch đang tìm câu trả lời...";
        messagesContainer.appendChild(loading);

        try {
            const response = await fetch((window.FM && window.FM.base ? window.FM.base : "") + "/api/chatbot.php", {
                method: "POST",
                cache: "no-store",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-Token": (window.FM && window.FM.csrf) || ""
                },
                body: JSON.stringify({ message: message })
            });

            const data = await response.json();
            loading.remove();

            if (!response.ok) {
                addMessage(data.reply || "Đã xảy ra lỗi. Bạn hãy thử lại.", "bot-message");
                return;
            }

            // Hiển thị câu trả lời
            addMessage(data.reply || "Mình chưa tìm được câu trả lời.", "bot-message");

            // Hiển thị danh sách món ăn (nếu có)
            if (Array.isArray(data.foods)) {
                data.foods.forEach(function (food) {
                    addFoodCard(food);
                });
            }

            // --- HIỂN THỊ NÚT THAO TÁC (ACTIONS) MỚI ---
            if (Array.isArray(data.actions) && data.actions.length > 0) {
                const actionDiv = document.createElement("div");
                actionDiv.className = "d-flex gap-2 mt-2 mb-3"; // Thêm margin-bottom

                data.actions.forEach(action => {
                    const btn = document.createElement("button");
                    btn.className = "btn btn-sm btn-outline-success";
                    btn.textContent = action.label;

                    if (action.type === 'link') {
                        btn.onclick = () => window.location.href = action.url;
                    } else if (action.type === 'add_plan') {
                        btn.onclick = async () => {
                            btn.disabled = true;
                            btn.textContent = "Đang lưu...";
                            const res = await fetch(window.FM.base + '/api/add_to_plan.php', {
                                method: 'POST',
                                cache: 'no-store',
                                headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': window.FM.csrf },
                                body: JSON.stringify({ food_id: action.food_id })
                            });
                            const resData = await res.json();
                            alert(resData.message);
                            btn.textContent = "Đã thêm!";
                        };
                    }
                    actionDiv.appendChild(btn);
                });
                messagesContainer.appendChild(actionDiv);
                messagesContainer.scrollTop = messagesContainer.scrollHeight;
            }
            // ------------------------------------------

        } catch (error) {
            loading.remove();
            addMessage("Không thể kết nối với máy chủ. Bạn hãy kiểm tra website và thử lại.", "bot-message");
            console.error("Chatbot error:", error);
        } finally {
            sendButton.disabled = false;
            messageInput.focus();
        }
    }

    // Lắng nghe sự kiện click nút Gửi
    sendButton.addEventListener("click", sendMessage);

    // Lắng nghe sự kiện nhấn Enter
    messageInput.addEventListener("keydown", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
            sendMessage();
        }
    });

    // Tin nhắn chào mừng ban đầu
    addMessage(
        "Xin chào! Mình là trợ lý FoodMatch. Bạn có thể hỏi mình về món ăn, kiến thức nấu ăn hoặc nhờ mình gợi ý món nhé!",
        "bot-message"
    );
});