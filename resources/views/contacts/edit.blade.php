@extends('layouts.app')

@section('title', 'Edit Contact')

@section('content')
    <h1>Edit Contact</h1>
    <form method="POST" action="{{ route('contacts.update', $contact) }}">
        @csrf
        @method('PUT')
        <div>
            <label for="name">Name</label><br>
            <input type="text" id="name" name="name" value="{{ old('name', $contact->name) }}">
            @error('name')<p style="color:red;">{{ $message }}</p>@enderror
        </div><br>
        <div>
            <label for="email">Email</label><br>
            <input type="email" id="email" name="email" value="{{ old('email', $contact->email) }}">
            @error('email')<p style="color:red;">{{ $message }}</p>@enderror
        </div><br>
        <x-button>Update Contact</x-button>
    </form>
@endsection
