<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>WebSocket Test</title>
    @vite(['resources/js/app.js'])
</head>
<body class="p-4">
    <h1>Laravel WebSocket Test</h1>
    <div id="messages" style="margin-top:20px; padding:10px; background:#f0f0f0; border-radius:6px;"></div>

    <script type="module">
        import Echo from 'laravel-echo';
        import Pusher from 'pusher-js';

        window.Pusher = Pusher;

        window.Echo = new Echo({
            broadcaster: 'pusher',
            key: 'local-key', // turi sutapti su tavo .env
            wsHost: window.location.hostname,
            wsPort: 6001,
            forceTLS: false,
            disableStats: true,
        });

        window.Echo.channel('public-channel')
            .listen('.message.sent', (e) => {
                console.log('Gauta žinutė:', e.message);
                document.getElementById('messages').innerHTML += `<p>💬 ${e.message}</p>`;
            });
    </script>
</body>
</html>
