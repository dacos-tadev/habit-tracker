<x-layout title="Verify your email">
    <main class="auth">
        @if (session('verification-email-failed'))
            <h1>Email not sent</h1>

            <p class="alert" role="alert">Your account is created, but we could not send the email to <strong>{{ auth()->user()->email }}</strong>. Wait a minute and send another one.</p>
        @else
            <h1>Check your email</h1>

            @if (session('status') === 'verification-link-sent')
                <p class="status" role="status">We sent you another email.</p>
            @endif

            <p>We sent a link to <strong>{{ auth()->user()->email }}</strong>. Open it to start using Habit Tracker.</p>

            @env('local')
                {{-- En local los correos no salen del ordenador: se quedan en Mailpit. --}}
                <p>The email does not reach your inbox. Read it at <a href="http://localhost:8025">http://localhost:8025</a>, which opens only from the computer running the app.</p>
            @endenv
        @endif

        @error('resend')
            <p class="alert" role="alert">{{ $message }}</p>
        @enderror

        <form method="post" action="{{ route('verification.send') }}" data-busy="Sending…">
            @csrf
            <button type="submit">Send another email</button>
        </form>
        <x-logout />
    </main>
</x-layout>
