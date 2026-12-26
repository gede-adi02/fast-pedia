<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FASTpedia') - Perpustakaan Digital FAST</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-fast.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600;700&family=IBM+Plex+Serif:wght@500;600&display=swap" rel="stylesheet">
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('fastpedia-theme');
                var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                if (saved === 'dark' || (saved !== 'light' && prefersDark)) {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen fast-canvas text-ink antialiased">
    @yield('body')
    @stack('scripts')
    <script>
        (function () {
            var storageKey = 'fastpedia-theme';

            function getSavedTheme() {
                try {
                    return localStorage.getItem(storageKey);
                } catch (e) {
                    return null;
                }
            }

            function saveTheme(theme) {
                try {
                    localStorage.setItem(storageKey, theme);
                } catch (e) {}
            }

            function isDarkActive() {
                return document.documentElement.classList.contains('dark');
            }

            function syncToggleButtons() {
                var dark = isDarkActive();
                var buttons = document.querySelectorAll('[data-theme-toggle]');
                buttons.forEach(function (button) {
                    button.setAttribute('aria-pressed', dark ? 'true' : 'false');
                    button.setAttribute('aria-label', dark ? 'Aktifkan mode terang' : 'Aktifkan mode malam');
                    button.setAttribute('title', dark ? 'Mode terang' : 'Mode malam');
                });
            }

            function applyTheme(dark, persist) {
                document.documentElement.classList.toggle('dark', dark);
                if (persist) {
                    saveTheme(dark ? 'dark' : 'light');
                }
                syncToggleButtons();
            }

            document.addEventListener('click', function (event) {
                var trigger = event.target.closest('[data-theme-toggle]');
                if (!trigger) {
                    return;
                }
                applyTheme(!isDarkActive(), true);
            });

            window.addEventListener('storage', function (event) {
                if (event.key !== storageKey) {
                    return;
                }
                var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                var nextDark = event.newValue === 'dark' || (event.newValue !== 'light' && prefersDark);
                applyTheme(nextDark, false);
            });

            if (window.matchMedia) {
                var mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');
                var handleSystemChange = function (event) {
                    if (!getSavedTheme()) {
                        applyTheme(event.matches, false);
                    }
                };
                if (typeof mediaQuery.addEventListener === 'function') {
                    mediaQuery.addEventListener('change', handleSystemChange);
                } else if (typeof mediaQuery.addListener === 'function') {
                    mediaQuery.addListener(handleSystemChange);
                }
            }

            syncToggleButtons();
        })();
    </script>
</body>
</html>