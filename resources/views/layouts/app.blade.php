<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Contacts MVC — Tutorial 2')</title>
</head>
<body>
    <nav>
        <a href="{{ route('contacts.index') }}">Contacts</a> |
        <a href="{{ route('contacts.create') }}">Add Contact</a>
    </nav>
    <hr>
    @if (session('success'))
        <p style="color: green;"><strong>{{ session('success') }}</strong></p>
    @endif
    <main>
        @yield('content')
    </main>
    <hr>
    <footer><small>Tutorial 2 &mdash; Laravel MVC, Blade &amp; Eloquent ORM</small></footer>
</body>
</html>
