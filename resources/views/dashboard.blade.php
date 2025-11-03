<!doctype html>
<html>

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dealer Dashboard</title>
    @vite(['resources/js/app.js'])
</head>

<body>
    <h2>Dealer Login Tracker</h2>
    <div id="logins"></div>

    <script type="module">
        import './bootstrap';

        window.Echo.channel('user-channel')
            .listen('.user.loggedin', (e) => {
                const div = document.getElementById('logins');
                const p = document.createElement('p');
                p.innerText = `✅ ${e.user.name} logged in at ${new Date().toLocaleTimeString()}`;
                div.prepend(p);
            });
    </script>
</body>

</html>