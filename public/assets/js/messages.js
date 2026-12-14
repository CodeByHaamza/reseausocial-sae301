document.addEventListener("DOMContentLoaded", () => {
    const chatBox = document.getElementById("chatMessages");
    const input = document.getElementById("messageInput");
    const form = document.getElementById("sendForm");
    const targetId = document.getElementById("toUser")?.value;

    if (!chatBox || !input || !form || !targetId) return;

    function fetchMessages() {
        if (document.hidden) return;
        fetch(`?page=fetchMessages&to=${encodeURIComponent(targetId)}`)
            .then(res => {
                if (!res.ok) throw new Error(`HTTP ${res.status}`);
                return res.json();
            })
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
            })
            .catch(err => console.error("Erreur polling messages:", err));
    }

    form.addEventListener("submit", (e) => {
        e.preventDefault();
        const text = input.value.trim();
        if (text === "") return;

        fetch("?page=sendMessage", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: `to=${encodeURIComponent(targetId)}&content=${encodeURIComponent(text)}`
        })
        .then(() => {
            input.value = "";
            fetchMessages();
        })
        .catch(err => console.error("Erreur envoi message:", err));
    });

    fetchMessages();
    const timer = setInterval(fetchMessages, 2500);
    document.addEventListener("visibilitychange", () => {
        if (!document.hidden) fetchMessages();
    });
    window.addEventListener("beforeunload", () => clearInterval(timer));

    function escapeHtml(text) {
        const map = { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#039;" };
        return String(text ?? "").replace(/[&<>"']/g, m => map[m]);
    }

    function formatTime(dateStr) {
        const d = new Date(dateStr);
        return Number.isNaN(d.getTime()) ? "" : d.toLocaleTimeString([], { hour: "2-digit", minute: "2-digit" });
    }
});
