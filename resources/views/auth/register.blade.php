<x-layout title="Create account">
    <main class="auth">
        <h1>Create account</h1>

        @error('timezone')
            <p class="alert" role="alert">{{ $message }}</p>
        @enderror

        <form method="post" action="{{ route('register.store') }}" data-busy="Creating account…" novalidate>
            @csrf
            <input type="hidden" name="timezone" data-timezone>
            <x-field name="email" label="Email" type="email" autocomplete="email" />
            <x-field name="password" label="Password" type="password" autocomplete="new-password" minlength="8" hint="At least 8 characters." />
            <x-field name="password_confirmation" label="Repeat password" type="password" autocomplete="new-password" />
            <button type="submit">Create account</button>
        </form>

        <p class="switch">Already have an account? <a href="{{ route('login') }}">Log in</a></p>
    </main>
</x-layout>
