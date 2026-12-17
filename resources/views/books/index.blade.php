<div class="filters">

  <a href="{{ route('books.index') }}">All</a>

  @foreach ($categories as $category)

    <a href="{{ route('books.index',

          ['category' => $category->id]) }}">

      {{ $category->name }}

    </a>

  @endforeach

</div>

<form method="GET"

      action="{{ route('books.index') }}">

  <input type="search" name="q"

         value="{{ request('q') }}"

         placeholder="Title or author">

  <button type="submit">Search</button>

</form>