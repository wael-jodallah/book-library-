<article class="card">

  <h3><a href="{{ route('books.show', $book->id) }}">

      {{ $book->title }}</a></h3>

  <p class="meta">

    {{ $book->author }} |

    {{ $book->category->name }} |

    {{ $book->created_at->format('Y-m-d') }}

  </p>

</article>