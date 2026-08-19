<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }} - Login</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body style="background-color: var(--gray-50); color: var(--text-default);" class="flex items-center justify-center min-h-screen">

        <div class="dga-card" style="width: 100%; max-width: 420px; margin: 24px; padding: 32px;">

            <h1 class="dga-text-xl dga-w-semibold" style="text-align: center; margin-bottom: 24px; color: var(--text-typography);">Login</h1>

            @if ($errors->any())
                <div class="dga-alert dga-alert-danger" style="margin-bottom: 16px;">
                    <ul style="list-style: none; margin: 0; padding: 0;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('status'))
                <div class="dga-alert dga-alert-success" style="margin-bottom: 16px;">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 24px;">
                    <label style="display: flex; align-items: center; gap: 8px; font-size: 0.875rem; color: var(--gray-600); cursor: pointer;">
                        <input type="checkbox" name="remember" style="margin: 0;">
                        Remember me
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="dga-text-sm" style="color: var(--text-link-primary); text-decoration: none;">
                            Forgot password?
                        </a>
                    @endif
                </div>

                <button type="submit" class="btn-primary" style="width: 100%;">
                    Log in
                </button>

                @if (Route::has('register'))
                    <p class="dga-text-sm" style="margin-top: 20px; text-align: center; color: var(--gray-500);">
                        Don't have an account?
                        <a href="{{ route('register') }}" style="color: var(--text-link-primary); text-decoration: none;">Register</a>
                    </p>
                @endif
            </form>
        </div>
    </body>
</html>
