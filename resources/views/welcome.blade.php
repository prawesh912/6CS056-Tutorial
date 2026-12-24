<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Contacts — Tutorial 1</title>
</head>
<body>
    <h1>All Contacts</h1>
    @if (session('success'))
        <p style="color: green;"><strong>{{ session('success') }}</strong></p>
    @endif
    <p><a href="/contact">+ Add New Contact</a></p>
    <ul>
        @forelse ($contacts as $contact)
            <li>{{ $contact->name }} &mdash; {{ $contact->email }}</li>
        @empty
            <li>No contacts submitted yet.</li>
        @endforelse
    </ul>
</body>
</html>
