<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form — Tutorial 1</title>
</head>
<body>
    <h1>Contact Form</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/contact">
        @csrf
        <div>
            <label for="name">Name:</label><br>
            <input type="text" id="name" name="name" value="{{ old('name') }}">
        </div>
        <br>
        <div>
            <label for="email">Email:</label><br>
            <input type="email" id="email" name="email" value="{{ old('email') }}">
        </div>
        <br>
        <button type="submit">Submit</button>
    </form>

    <br>
    <a href="/">View All Contacts</a>
</body>
</html>
