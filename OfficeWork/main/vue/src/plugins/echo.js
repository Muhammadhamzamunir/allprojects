import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

// Configure Pusher
window.Pusher = Pusher;

const echo = new Echo({
    broadcaster: 'pusher',
    key: '17c54a81bdd79b21514e',
    cluster: 'ap2',
    forceTLS: true
});

export default echo;
