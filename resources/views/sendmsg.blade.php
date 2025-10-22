<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Send Message</title>
    @vite(['resources/js/app.js'])
</head>
<body class="p-4">
    <h1>Send a Message</h1>
    <form id="msgForm">
        <input type="text" id="message" placeholder="Enter message" required>
        <button type="submit">Send</button>
    </form>

    <script>
        document.getElementById('msgForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const message = document.getElementById('message').value;

            fetch('/sendmsg', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ message })
            }).then(res => res.json())
              .then(data => {
                  document.getElementById('message').value = '';
                  console.log('Message sent:', data);
              });
        });
    </script>
</body>
</html>
