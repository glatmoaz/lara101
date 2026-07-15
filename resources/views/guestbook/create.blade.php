@extends('layouts.app')

@section('title', 'Add Guestbook Message')

@section('content')

    <h1>Add Guestbook Message</h1>

    <p>
        Enter your name and leave a message below.
    </p>

    @if ($errors->any())
        <div class="errors">
            <strong>
                Please correct the following errors:
            </strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('guestbook.store') }}"
        method="POST"
    >
        @csrf

        <label for="name">
            Name
        </label>

        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name') }}"
            maxlength="100"
        >

        @error('name')
            <div>
                {{ $message }}
            </div>
        @enderror

        <label for="message">
            Message
        </label>

        <textarea
            id="message"
            name="message"
            maxlength="1000"
        >{{ old('message') }}</textarea>

        @error('message')
            <div>
                {{ $message }}
            </div>
        @enderror

        <button type="submit">
            Submit Message
        </button>
    </form>

@endsection
