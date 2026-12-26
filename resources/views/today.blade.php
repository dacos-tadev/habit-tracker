<x-layout title="Today">
    <header class="topbar">
        <h1>Today</h1>
        <form method="post" action="{{ route('logout') }}" data-busy="Logging out…">
            @csrf
            <button type="submit" class="quiet">Log out</button>
        </form>
    </header>
    <main>
        <div class="empty">
            <h2>No habits yet</h2>
            <p>Your habits for today will show up here.</p>
        </div>
    </main>
</x-layout>
