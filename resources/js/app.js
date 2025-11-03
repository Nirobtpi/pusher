// Import bootstrap.js (Laravel Echo + Pusher)
import './bootstrap';

// Realtime login listener
window.Echo.channel('user-channel')
    .listen('.user.loggedin', (e) => {
        const div = document.getElementById('logins');
        if (!div) return;

        const p = document.createElement('p');
        p.innerText = `✅ ${e.user.name} logged in at ${new Date().toLocaleTimeString()}`;
        div.prepend(p);
    });

