<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }} - Register</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body style="background-color: var(--gray-50); color: var(--text-default);" class="flex items-center justify-center min-h-screen">

        <div class="dga-card" style="width: 100%; max-width: 420px; margin: 24px; padding: 32px;">

            <h1 class="dga-text-xl dga-w-semibold" style="text-align: center; margin-bottom: 24px; color: var(--text-typography);">Register</h1>

            @if ($errors->any())
                <div class="dga-alert dga-alert-danger" style="margin-bottom: 16px;">
                    <ul style="list-style: none; margin: 0; padding: 0;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-group">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required>
                </div>

                <button type="submit" class="btn-primary" style="width: 100%;">
                    Register
                </button>

                @if (Route::has('login'))
                    <p class="dga-text-sm" style="margin-top: 20px; text-align: center; color: var(--gray-500);">
                        Already have an account?
                        <a href="{{ route('login') }}" style="color: var(--text-link-primary); text-decoration: none;">Login</a>
                    </p>
                @endif
            </form>
        </div>
    </body>
</html>
