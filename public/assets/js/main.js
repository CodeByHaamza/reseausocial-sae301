// La recherche de membres de l'en-tête.

document.addEventListener("DOMContentLoaded", () => {
    const input = document.getElementById("searchUser");
    const box = document.getElementById("searchResults");
    if (!input || !box) return;

    let timer = 0;
    let latest = 0;

    const say = (text) => {
        const line = document.createElement("p");
        line.className = "search-note";
        line.textContent = text;
        box.replaceChildren(line);
        box.style.display = "block";
    };

    const link = (href, title, className, ...content) => {
        const a = document.createElement("a");
        a.href = href;
        a.title = title;
        a.className = className;
        a.append(...content);
        return a;
    };

    const row = (user) => {
        const avatar = document.createElement("img");
        avatar.src = user.avatar;
        avatar.alt = "";
        avatar.className = "user-avatar";
        const name = document.createElement("span");
        name.className = "user-name";
        name.textContent = user.username;
        const item = document.createElement("div");
        item.className = "user-item";
        item.append(
            link(`?page=profile&action=show&id=${user.id_user}`, "Voir le profil", "user-link", avatar, name),
            link(`?page=messages&to=${user.id_user}`, "Écrire un message", "btn-msg", "💬"),
        );
        return item;
    };

    const search = async (query) => {
        const mine = ++latest;
        try {
            const answer = await fetch(`?page=searchUsers&q=${encodeURIComponent(query)}`);
            if (!answer.ok) throw new Error(`HTTP ${answer.status}`);
            const users = await answer.json();
            if (mine !== latest) return; // une frappe plus récente a pris le relais
            if (users.length === 0) say("Aucun membre trouvé.");
            else box.replaceChildren(...users.map(row));
        } catch (error) {
            console.error("Recherche impossible :", error);
            say("La recherche ne répond pas.");
        }
    };

    input.addEventListener("input", () => {
        clearTimeout(timer);
        const query = input.value.trim();
        if (query.length < 2) {
            latest++;
            box.style.display = "none";
            return;
        }
        say("Recherche…");
        timer = setTimeout(() => search(query), 250);
    });
    document.addEventListener("click", (event) => {
        if (!input.contains(event.target) && !box.contains(event.target)) box.style.display = "none";
    });
});
