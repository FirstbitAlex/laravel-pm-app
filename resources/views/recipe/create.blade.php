<form action="{{ route('recipe.store') }}" method="POST">
    @csrf

    <select name="recipe_category">
        @foreach ($recipe_categories as $key => $val)
            <option value="{{ $key }}">
                {{ $val }}
            </option>
        @endforeach
    </select>

    <input type="text" name="name">
    <button type='submit'>
        Save
    </button>
</form>
