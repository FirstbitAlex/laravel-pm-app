<h1>Ingredients Index</h1>

<a href="{{ route('ingredient.create') }}">
    Создать новый ингредиент
</a>

<br>

<ul class="recipe-list">
    @foreach ($ingredient_list as $item)
        <li>
            {{ $item }}
        </li>
    @endforeach
</ul>
