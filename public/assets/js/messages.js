document.addEventListener("DOMContentLoaded", () => {

    const chatBox = document.getElementById("chatMessages");
    const input = document.getElementById("messageInput");
    const form = document.getElementById("sendForm");
    const targetId = document.getElementById("toUser")?.value;

    if (!chatBox || !input || !form || !targetId) return;

    // 🔄 Rafraîchissement de la discussion
    function fetchMessages() {
        fetch(`?page=fetchMessages&to=${targetId}`)
            .then(res => res.json())
            .then(messages => {
                chatBox.innerHTML = "";

                messages.forEach(msg => {
                    const bubble = document.createElement("div");
                    bubble.classList.add(
                        "chat-bubble",
                        msg.sender_id == window.currentUserId ? "mine" : "theirs"
                    );

                    bubble.innerHTML = `
                        <div class="chat-content">${escapeHtml(msg.contenu)}</div>
                        <div class="chat-time">${formatTime(msg.date_envoi)}</div>
                    `;

                    chatBox.appendChild(bubble);
                });

                chatBox.scrollTop = chatBox.scrollHeight;
            });
    }

    // 🔥 Envoi du message
    form.addEventListener("submit", (e) => {
        e.preventDefault();
        const text = input.value.trim();
        if (text === "") return;

        fetch("?page=sendMessage", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: `to=${targetId}&content=${encodeURIComponent(text)}`
        })
        .then(() => {
            input.value = "";
            fetchMessages();
        });
    });

    // 🔁 Rafraîchissement auto chaque 1 sec
    fetchMessages();
    setInterval(fetchMessages, 1000);

    // Utilitaires
    function escapeHtml(text) {
        const map = {
            "&": "&amp;", "<": "&lt;", ">": "&gt;",
            '"': "&quot;", "'": "&#039;"
        };
        return text.replace(/[&<>"']/g, m => map[m]);
    }

    function formatTime(dateStr) {
        const d = new Date(dateStr);
        return d.toLocaleTimeString([], { hour: "2-digit", minute: "2-digit" });
    }
});
