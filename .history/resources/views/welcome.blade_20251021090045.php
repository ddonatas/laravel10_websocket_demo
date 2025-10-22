<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>WebSocket Test</title>
    @vite(['resources/js/app.js'])
</head>
<body>
    <h1>Laravel WebSockets Demo</h1>
    <button id="send">Siųsti pranešimą</button>
    <div id="messages"></div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const button = document.getElementById('send');
            button.addEventListener('click', () => {
                fetch('/send');
            });

            if (window.Echo) {
                window.Echo.channel('public-channel')
                    .listen('.message.sent', (e) => {
                        console.log('Received event:', e);

                        const box = document.getElementById('messages');
                        const div = document.createElement('div');
                        div.textContent = e.message;
                        box.appendChild(div);
                    });
            } else {
                console.error('❌ window.Echo not defined — check @vite or app.js');
            }
        });
    </script>
</body>
</html>
