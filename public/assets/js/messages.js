// La conversation ouverte : elle se rafraîchit seule tant que l'onglet est visible.

document.addEventListener("DOMContentLoaded", () => {
    const REFRESH_MS = 2500;
    const box = document.getElementById("chatMessages");
    const input = document.getElementById("messageInput");
    const form = document.getElementById("sendForm");
    const target = document.getElementById("toUser")?.value;
    if (!box || !input || !form || !target) return;

    let shown = 0;

    const bubble = (message) => {
        const text = document.createElement("div");
        text.className = "chat-content";
        text.textContent = message.contenu;
        const time = document.createElement("div");
        time.className = "chat-time";
        time.textContent = new Date(message.date_envoi.replace(" ", "T"))
            .toLocaleTimeString([], { hour: "2-digit", minute: "2-digit" });
        const node = document.createElement("div");
        node.className = `chat-bubble ${String(message.sender_id) === target ? "theirs" : "mine"}`;
        node.append(text, time);
        return node;
    };

    const refresh = async () => {
        if (document.hidden) return;
        try {
            const answer = await fetch(`?page=fetchMessages&to=${target}`);
            if (!answer.ok) throw new Error(`HTTP ${answer.status}`);
            const messages = await answer.json();
            // Rien de neuf : ne pas ramener en bas quelqu'un qui relit le début.
            if (messages.length === shown) return;
            shown = messages.length;
            box.replaceChildren(...messages.map(bubble));
            box.scrollTop = box.scrollHeight;
        } catch (error) {
            console.error("Lecture des messages impossible :", error);
        }
    };

    form.addEventListener("submit", async (event) => {
        event.preventDefault();
        const content = input.value.trim();
        if (content === "") return;
        const answer = await fetch("?page=sendMessage", {
            method: "POST",
            body: new URLSearchParams({
                to: target, content,
                csrf_token: document.querySelector('meta[name="csrf-token"]').content,
            }),
        }).catch(() => null);
        if (!answer?.ok) {
            alert("Le message n'est pas parti. Recharge la page et réessaie.");
            return;
        }
        input.value = "";
        refresh();
    });

    refresh();
    setInterval(refresh, REFRESH_MS);
    document.addEventListener("visibilitychange", refresh);
});
