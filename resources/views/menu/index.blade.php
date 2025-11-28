<h1>Menu Index</h1>

<a href="{{ route('menu.create') }}">
    Создать новое меню
</a>

<br>

<ul class="menu-list">
    @foreach ($menu_list as $item)
        <li>
            {{ $item }}
        </li>
    @endforeach
</ul>
