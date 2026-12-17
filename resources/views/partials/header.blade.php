<header>

  <a class="brand" href="{{ route('home') }}">

    Book Library

  </a>

  <nav>

    <a href="{{ route('home') }}"

       class="{{ request()->routeIs('home')

                 ? 'active' : '' }}">Home</a>

    <a href="{{ route('books.index') }}">Books</a>

    <a href="{{ route('about') }}">About</a>

    <a href="{{ route('contact') }}">Contact</a>

  </nav>

</header>