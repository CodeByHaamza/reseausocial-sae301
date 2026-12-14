document.addEventListener("DOMContentLoaded", () => {
    const searchInput = document.getElementById("searchUser");
    const resultsBox = document.getElementById("searchResults");

    if (!searchInput || !resultsBox) {
        console.error("Éléments de recherche introuvables");
        return;
    }

    // Fermer les résultats si on clique ailleurs
    document.addEventListener("click", (e) => {
        if (!searchInput.contains(e.target) && !resultsBox.contains(e.target)) {
            resultsBox.style.display = "none";
        }
    });

    // Recherche en temps réel
    let searchTimeout;
    searchInput.addEventListener("keyup", () => {
        const query = searchInput.value.trim();

        // Cache les résultats si la recherche est vide
        if (query.length < 2) {
            resultsBox.style.display = "none";
            return;
        }

        // Debounce : attendre 300ms après la dernière frappe
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            performSearch(query);
        }, 300);
    });

    function performSearch(query) {
        // Affiche un loader
        resultsBox.innerHTML = "<p style='padding:10px; color:#999;'>Recherche...</p>";
        resultsBox.style.display = "block";

        // ✅ CORRECTION : backticks autour de l'URL
        fetch(`?page=searchUsers&q=${encodeURIComponent(query)}`)
            .then(res => {
                if (!res.ok) {
                    throw new Error('Erreur réseau');
                }
                return res.json();
            })
            .then(users => {
                resultsBox.innerHTML = "";
                resultsBox.style.display = "block";

                if (users.length === 0) {
                    resultsBox.innerHTML = "<p style='padding:10px; color:#999;'>Aucun utilisateur trouvé.</p>";
                    return;
                }

                users.forEach(user => {
                    const item = document.createElement("div");
                    item.classList.add("user-item");
                    
                    // Avatar
                    const avatar = user.photo || 'default.png';
                    
                    item.innerHTML = `
                        <img src="public/assets/uploads/pp/${avatar}" 
                             alt="${user.username}" 
                             class="user-avatar">
                        <span class="user-name">${escapeHtml(user.username)}</span>
                        <div class="user-actions">
                            <button class="btn-add" data-id="${user.id_user}" title="Ajouter">➕</button>
                            <button class="btn-msg" data-id="${user.id_user}" title="Message">💬</button>
                            <button class="btn-view" data-id="${user.id_user}" title="Voir profil">👤</button>
                        </div>
                    `;
                    resultsBox.appendChild(item);
                });

                // Ajouter ami
                document.querySelectorAll(".btn-add").forEach(btn => {
                    btn.addEventListener("click", (e) => {
                        e.stopPropagation();
                        const id = e.target.dataset.id;
                        const button = e.target;
                        
                        button.disabled = true;
                        button.textContent = "⏳";

                        // ✅ CORRECTION : backticks autour de l'URL
                        fetch(`?page=addFriend&id=${id}`)
                            .then(res => res.text())
                            .then(msg => {
                                alert(msg);
                                button.textContent = "✅";
                                setTimeout(() => {
                                    button.disabled = false;
                                    button.textContent = "➕";
                                }, 2000);
                            })
                            .catch(err => {
                                console.error(err);
                                alert("Erreur lors de l'ajout");
                                button.disabled = false;
                                button.textContent = "➕";
                            });
                    });
                });

                // Message privé
                document.querySelectorAll(".btn-msg").forEach(btn => {
                    btn.addEventListener("click", (e) => {
                        e.stopPropagation();
                        const id = e.target.dataset.id;
                        window.location.href = `?page=messages&to=${id}`;
                    });
                });

                // Voir profil
                document.querySelectorAll(".btn-view").forEach(btn => {
                    btn.addEventListener("click", (e) => {
                        e.stopPropagation();
                        const id = e.target.dataset.id;
                        window.location.href = `?page=profile&action=show&id=${id}`;
                    });
                });
            })
            .catch(err => {
                console.error('Erreur lors de la recherche:', err);
                resultsBox.innerHTML = "<p style='padding:10px; color:red;'>❌ Erreur de connexion</p>";
            });
    }

    // Fonction pour échapper le HTML (sécurité XSS)
    function escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, m => map[m]);
    }
});