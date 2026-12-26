<x-layout title="Verify your email">
    <main class="auth">
        <h1>Check your email</h1>

        @if (session('status') === 'verification-link-sent')
            <p class="status" role="status">We sent you another email.</p>
        @endif

        @error('resend')
            <p class="alert" role="alert">{{ $message }}</p>
        @enderror

        <p>We sent a link to <strong>{{ auth()->user()->email }}</strong>. Open it to start using Habit Tracker.</p>

        <form method="post" action="{{ route('verification.send') }}" data-busy="Sending…">
            @csrf
            <button type="submit">Send another email</button>
        </form>
        <x-logout />
    </main>
</x-layout>
