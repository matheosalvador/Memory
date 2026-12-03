/* ---------------------------------------------------------
   TCHAT PAR JEU
   Besoin de : window.GAME_ID (getGameIdScript), window.CHAT_URL,
   window.CHAT_USER_ID (partials/chat.php)
--------------------------------------------------------- */
(() => {
    const chatBox    = document.getElementById('chatbox');
    const chatToggle = document.getElementById('chat-toggle');
    if (!chatBox || !chatToggle) return;

    // Ouvrir / fermer
    function setOpen(open) {
        chatBox.classList.toggle('visible', open);
        chatToggle.setAttribute('aria-pressed', open ? 'true' : 'false');
    }

    chatToggle.addEventListener('click', () => setOpen(!chatBox.classList.contains('visible')));

    document.addEventListener('click', (e) => {
        if (!chatBox.classList.contains('visible')) return;
        if (chatBox.contains(e.target) || chatToggle.contains(e.target)) return;
        setOpen(false);
    });

    // Pas connecté ou pas de jeu : juste le message "Log in"
    const chatBody  = chatBox.querySelector('.chat-body');
    const chatForm  = chatBox.querySelector('form.chat-input');
    const chatInput = chatForm?.querySelector('input');
    if (!chatForm || !window.GAME_ID) return;

    const USER_ID = window.CHAT_USER_ID;
    let lastSignature = '';

    // Toujours échapper ce qui vient des joueurs
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = String(text ?? '');
        return div.innerHTML;
    }

    // Un lien http(s) vers une image s'affiche comme image
    function isImageUrl(text) {
        return /^https?:\/\/\S+\.(gif|png|jpe?g|webp)(\?\S*)?$/i.test(text);
    }

    function renderMessages(messages) {
        const signature = messages.map(m => m.id).join(',');
        if (signature === lastSignature) return; // rien de nouveau
        lastSignature = signature;

        chatBody.innerHTML = messages.map(msg => {
            const isMe = Number(msg.user_id) === Number(USER_ID);
            const content = isImageUrl(msg.message)
                ? `<img src="${escapeHtml(msg.message)}" class="chat-gif" alt="" loading="lazy">`
                : escapeHtml(msg.message);

            return `
                <div class="message ${isMe ? 'right' : 'left'}">
                    <span class="sender">${isMe ? 'You' : escapeHtml(msg.pseudo)}</span>
                    <div class="bubble">${content}</div>
                    <span class="time">${escapeHtml(msg.created_at)}</span>
                </div>`;
        }).join('');

        chatBody.scrollTop = chatBody.scrollHeight;

        // Petit bonus : le dernier GIF envoyé par moi devient un GIF de chat aléatoire
        const myGifs = chatBody.querySelectorAll('.right .chat-gif');
        if (myGifs.length) {
            const lastGif = myGifs[myGifs.length - 1];
            fetch('https://api.thecatapi.com/v1/images/search?mime_types=gif')
                .then(res => res.json())
                .then(data => { if (data[0]?.url) lastGif.src = data[0].url; })
                .catch(() => {});
        }
    }

    function loadMessages() {
        fetch(`${window.CHAT_URL}?action=load&game_id=${encodeURIComponent(window.GAME_ID)}`)
            .then(res => res.json())
            .then(data => {
                if (data.status === 'OK') renderMessages(data.messages);
                else console.error('Chat load:', data.message);
            })
            .catch(err => console.error('Chat load:', err));
    }

    chatForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const msg = chatInput.value.trim();

        if (msg.length < 3) {
            alert('Votre message doit contenir au moins 3 caractères.');
            return;
        }

        const body = new URLSearchParams({ game_id: window.GAME_ID, message: msg });

        fetch(`${window.CHAT_URL}?action=send`, {
            method: 'POST',
            headers: { 'X-CSRF-Token': window.CSRF_TOKEN },
            body
        })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'OK') {
                    chatInput.value = '';
                    loadMessages();
                } else {
                    alert(data.message || "Le message n'a pas pu être envoyé.");
                }
            })
            .catch(err => console.error('Chat send:', err));
    });

    loadMessages();
    setInterval(loadMessages, 10000);
})();
