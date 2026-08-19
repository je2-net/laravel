<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }} - Dashboard</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body style="background-color: var(--gray-50); color: var(--text-default); min-height: 100vh;">

        <header class="dga-navbar">
            <div style="display: flex; align-items: center; gap: 24px; min-width: 0;">
                <a href="{{ route('dashboard') }}" class="dga-navbar-brand">
                    <span class="dga-brand-mark">{{ substr(config('app.name', 'A'), 0, 1) }}</span>
                    {{ config('app.name', 'App') }}
                </a>

                <nav class="dga-navbar-nav">
                    <a href="{{ route('dashboard') }}" class="dga-nav-link active">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12 11.204 3.045a1.126 1.126 0 0 1 1.592 0L21.75 12m-9.75-5.25v6m-5.25 0h10.5M6.75 15.75h10.5" /></svg>
                        Dashboard
                    </a>
                    <a href="/forms" class="dga-nav-link">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2Z" /></svg>
                        Forms
                    </a>

                    <div class="dga-nav-dropdown" id="quick-actions">
                        <button type="button" class="dga-nav-link" aria-haspopup="menu" aria-expanded="false">
                            Quick Actions
                            <svg class="dga-chevron" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg>
                        </button>
                        <div class="dga-dropdown-menu" id="quick-actions-menu" hidden>
                            <a href="/forms" class="dga-dropdown-item">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                                Add New
                            </a>
                            <a href="{{ route('dashboard') }}" class="dga-dropdown-item">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" /></svg>
                                View Reports
                            </a>
                            <a href="{{ route('dashboard') }}" class="dga-dropdown-item">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2Z" /></svg>
                                Documentation
                            </a>
                        </div>
                    </div>
                </nav>
            </div>

            <div class="dga-navbar-right">
                <div class="dga-navbar-actions">
                    <button type="button" class="icon-btn" title="Notifications" aria-label="Notifications">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" /></svg>
                    </button>
                </div>

                <div class="dga-nav-dropdown" id="user-menu">
                    <button type="button" class="dga-avatar-btn" aria-haspopup="menu" aria-expanded="false">
                        <span class="avatar avatar-md" style="background-color: var(--primary-600);">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </span>
                        <span class="dga-avatar-name">{{ auth()->user()->name }}</span>
                        <svg class="dga-chevron" style="width: 14px; height: 14px; color: var(--gray-400);" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg>
                    </button>
                    <div class="dga-dropdown-menu" id="user-menu-menu" style="left: auto; right: 0;" hidden>
                        <div style="padding: 8px 12px; border-bottom: 1px solid var(--gray-100); margin-bottom: 4px;">
                            <div class="dga-text-sm dga-w-semibold" style="color: var(--gray-900);">{{ auth()->user()->name }}</div>
                            <div class="dga-text-xs" style="color: var(--gray-500);">{{ auth()->user()->email }}</div>
                        </div>
                        <a href="{{ route('dashboard') }}" class="dga-dropdown-item">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /></svg>
                            Profile
                        </a>
                        <a href="{{ route('dashboard') }}" class="dga-dropdown-item">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.24-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.992a7.723 7.723 0 0 1 0-.255c.007-.378-.138-.75-.43-.991l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /></svg>
                            Settings
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dga-dropdown-item danger">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" /></svg>
                                Log out
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main style="max-width: 1200px; margin: 0 auto; padding: 24px;">
            <div class="dga-card">
                <div class="dga-card-header">
                    <div>
                        <h1 class="dga-text-lg dga-w-semibold" style="color: var(--text-typography);">Dashboard</h1>
                        <p class="dga-text-sm" style="color: var(--gray-500); margin-top: 2px;">Welcome, {{ auth()->user()->name }}!</p>
                    </div>
                </div>
                <div class="dga-card-body">
                    <p class="dga-text-sm" style="color: var(--gray-600);">This is your dashboard. Use the navigation bar above to explore the app.</p>
                </div>
            </div>
        </main>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                function setupDropdown(wrapperId, menuId) {
                    var wrapper = document.getElementById(wrapperId);
                    var menu = document.getElementById(menuId);
                    var trigger = wrapper.querySelector('button');
                    if (!wrapper || !menu) return;

                    function close() {
                        wrapper.classList.remove('open');
                        menu.hidden = true;
                        if (trigger) trigger.setAttribute('aria-expanded', 'false');
                    }

                    trigger.addEventListener('click', function (e) {
                        e.stopPropagation();
                        var open = wrapper.classList.toggle('open');
                        menu.hidden = !open;
                        trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
                    });

                    document.addEventListener('click', function (e) {
                        if (!wrapper.contains(e.target)) close();
                    });

                    document.addEventListener('keydown', function (e) {
                        if (e.key === 'Escape') close();
                    });
                }

                setupDropdown('quick-actions', 'quick-actions-menu');
                setupDropdown('user-menu', 'user-menu-menu');
            });
        </script>
    </body>
</html>
