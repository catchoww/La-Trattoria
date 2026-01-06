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

    const toggle = document.getElementById('chat-toggle');
    const chatWindow = document.getElementById('chat-window');
    const closeBtn = document.getElementById('chat-close');
    const form = document.getElementById('chat-form');
    const input = document.getElementById('chat-input');
    const body = document.getElementById('chat-body');

    if (!toggle || !chatWindow) return;

    toggle.addEventListener('click', () => {
        chatWindow.style.display = 'block';
    });

    closeBtn.addEventListener('click', () => {
        chatWindow.style.display = 'none';
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        const message = input.value.trim();
        if (!message) return;

        body.innerHTML += `
            <div class="text-end mb-2">
                <span class="badge bg-secondary">${message}</span>
            </div>
        `;

        input.value = '';
        body.scrollTop = body.scrollHeight;
    });

    toggle.addEventListener('click', () => {
        chatWindow.style.display = 'block';
        setTimeout(() => chatWindow.classList.add('open'), 10);
    });

    closeBtn.addEventListener('click', () => {
        chatWindow.classList.remove('open');
        setTimeout(() => chatWindow.style.display = 'none', 300);
    });


    // Partie pour pouvoir déplaccer la chatbox
    function makeDraggable(element) {
        let offsetX = 0, offsetY = 0, isDown = false;

        element.addEventListener('mousedown', function(e) {
            isDown = true;
            offsetX = element.offsetLeft - e.clientX;
            offsetY = element.offsetTop - e.clientY;
        });

        document.addEventListener('mouseup', function() {
            isDown = false;
        });

        document.addEventListener('mousemove', function(e) {
            if (isDown) {
                element.style.left = (e.clientX + offsetX) + 'px';
                element.style.top = (e.clientY + offsetY) + 'px';
            }
        });
    }

    makeDraggable(document.getElementById('chat-window'));

});

