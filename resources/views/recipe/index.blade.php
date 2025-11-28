<h1>Recipe Index</h1>

<a href="{{ route('recipe.create') }}">
    Создать новый
</a>

<br>

<ul class="recipe-list">
    @foreach ($recipe_list as $item)
        <li>
            {{ $item }}
        </li>
    @endforeach
</ul>
