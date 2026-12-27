<x-layout title="Habits" script="/js/habits.js">
    <header class="page-head">
        <a class="back" href="{{ route('today', [], false) }}"><x-icon name="chevron-left" />Today</a>
        <h1>Habits</h1>
    </header>

    <main>
        @if ($habits->isNotEmpty())
            <ul class="habits">
                @foreach ($habits as $habit)
                    <li>
                        <a class="habit" href="{{ route('habits.show', $habit, false) }}">
                            <h2 class="about">{{ $habit->name }}</h2>
                            <x-icon name="chevron-right" />
                        </a>
                    </li>
                @endforeach
            </ul>
        @else
            <div class="empty">
                <h2>No habits yet</h2>
                <p>Add your first one on <a href="{{ route('today', [], false) }}">Today</a>.</p>
            </div>
        @endif
    </main>
</x-layout>
