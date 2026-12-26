<x-layout title="Link not valid">
    <main class="auth">
        <h1>This link does not work</h1>

        <p>It has expired, is incomplete or belongs to another account. Log in with the account that received it and ask for a new email.</p>

        <p><a href="{{ route('verification.notice') }}">Continue</a></p>
        <x-logout />
    </main>
</x-layout>
