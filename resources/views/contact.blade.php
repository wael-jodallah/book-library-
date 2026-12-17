<form method="POST" action="{{ route('contact.send') }}">

  @csrf

  <input name="name" value="{{ old('name') }}">

  @error('name') <span>{{ $message }}</span> @enderror

  ...

</form>