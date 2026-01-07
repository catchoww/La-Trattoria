import './stimulus_bootstrap.js';
/*
 * Welcome to your app's main JavaScript file!
 *
 * This file will be included onto the page via the importmap() Twig function,
 * which should already be in your base.html.twig.
 */
import './styles/app.css';

console.log('This log comes from assets/app.js - welcome to AssetMapper! 🎉');

document.addEventListener('DOMContentLoaded', function () {

    // variables
    const toggle = document.getElementById('chat-toggle');
    const chatWindow = document.getElementById('chat-window');
    const chatHeader = document.getElementById('chat-header');
    const closeBtn = document.getElementById('chat-close');
    const form = document.getElementById('chat-form');
    const input = document.getElementById('chat-input');
    const body = document.getElementById('chat-body');

    if (!toggle || !chatWindow) return;

    // ouverture/fermeture de la case
    toggle.addEventListener('click', () => {
        chatWindow.style.display = 'block';
        setTimeout(() => chatWindow.classList.add('open'), 10);
    });

    closeBtn.addEventListener('click', () => {
        chatWindow.classList.remove('open');
        setTimeout(() => chatWindow.style.display = 'none', 300);
    });

    // envoi du message et réponse
    form.addEventListener('submit', function (e) {
        e.preventDefault();

        const message = input.value.trim();
        console.log("Submit OK, message =", message);
        if (!message) return;

        // Affichage du message user
        body.innerHTML += `
            <div class="text-end mb-2">
                <span class="badge bg-secondary">${message}</span>
            </div>
        `;
        console.log("Envoi au backend…");
        // Envoi au backend
        fetch('/chatbot', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: new URLSearchParams({message})
        })

            .then(res => res.json())
            .then(data => {
                const reply = data.reply;
                console.log("Réponse backend :", data);
                body.innerHTML += `
                <div class="mb-2">
                    <span class="badge bg-primary">${reply.replace(/\n/g, '<br>')}</span>
                </div>
            `;

                body.scrollTop = body.scrollHeight;
            });

        input.value = '';
        body.scrollTop = body.scrollHeight;
    });

    // déplacement de la case
    function makeMovable(Header, window) {
        let offsetX = 0, offsetY = 0, isDown = false;

        Header.addEventListener('mousedown', function(e) {
            isDown = true;
            offsetX = window.offsetLeft - e.clientX;
            offsetY = window.offsetTop - e.clientY;
            Header.style.userSelect = "none";
        });

        document.addEventListener('mouseup', function() {
            isDown = false;
            Header.style.userSelect = "auto";
        });

        document.addEventListener('mousemove', function(e) {
            if (isDown) {
                window.style.left = (e.clientX + offsetX) + 'px';
                window.style.top = (e.clientY + offsetY) + 'px';
            }
        });
    }

    if (chatHeader && chatWindow) {
        makeMovable(chatHeader, chatWindow);
    }

});
