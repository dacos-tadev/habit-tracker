<form method="post" action="{{ route('logout') }}" data-busy="Logging out…">
    @csrf
    <button type="submit" class="quiet">Log out</button>
</form>
