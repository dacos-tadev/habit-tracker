<x-layout title="Log in">
    <main class="auth">
        <h1>Log in</h1>

        <form method="post" action="{{ route('login.store') }}" data-busy="Logging in…" novalidate>
            @csrf
            <x-field name="email" label="Email" type="email" autocomplete="username" />
            <x-field name="password" label="Password" type="password" autocomplete="current-password" />
            <button type="submit">Log in</button>
        </form>

        <p class="switch">New here? <a href="{{ route('register') }}">Create account</a></p>
    </main>
</x-layout>
