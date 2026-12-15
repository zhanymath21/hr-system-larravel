<x-guest-layout>
    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif

    <div class="brand-badge">
        <svg style="width:1.75rem;height:1.75rem" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
        </svg>
    </div>
    <h1>Welcome Back</h1>
    <p class="subtitle">Sign in to continue to your account</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                placeholder="you@example.com" required autofocus autocomplete="username">
            @error('email')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <div class="row-between">
                <label for="password">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="link">Forgot password?</a>
                @endif
            </div>
            <input id="password" type="password" name="password" placeholder="••••••••" required
                autocomplete="current-password">
            @error('password')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <label class="remember">
            <input id="remember_me" type="checkbox" name="remember">
            Remember me
        </label>

        <button type="submit">Sign In</button>
    </form>
</x-guest-layout>
