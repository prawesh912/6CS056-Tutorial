@extends('layouts.app')

@section('title', 'All Contacts')

@section('content')
    <h1>Contacts</h1>
    @forelse ($contacts as $contact)
        <div style="margin-bottom: 10px;">
            <strong>{{ $contact->name }}</strong> ({{ $contact->email }})
            &mdash; <a href="{{ route('contacts.show', $contact) }}">View</a>
            | <a href="{{ route('contacts.edit', $contact) }}">Edit</a>
            | <form action="{{ route('contacts.destroy', $contact) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <x-button>Delete</x-button>
              </form>
        </div>
    @empty
        <p>No contacts found.</p>
    @endforelse
@endsection
