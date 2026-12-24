@extends('layouts.app')

@section('title', $contact->name)

@section('content')
    <h1>{{ $contact->name }}</h1>
    <p><strong>Email:</strong> {{ $contact->email }}</p>
    <p><strong>Created:</strong> {{ $contact->created_at?->format('d M Y H:i') }}</p>
    <a href="{{ route('contacts.edit', $contact) }}">Edit</a> |
    <a href="{{ route('contacts.index') }}">Back</a>
@endsection
