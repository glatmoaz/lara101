@extends('layouts.app')

@section('title', 'Guestbook Messages')

@section('content')

    <h1>Guestbook Messages</h1>

    <p>
        Messages left by visitors are displayed below.
    </p>

    <p>
        <a href="{{ route('guestbook.create') }}">
            Add a New Message
        </a>
    </p>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if ($guestbooks->isEmpty())
        <p>No guestbook messages have been submitted.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Name</th>
                    <th>Message</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($guestbooks as $guestbook)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $guestbook->name }}
                        </td>

                        <td>
                            {{ $guestbook->message }}
                        </td>

                        <td>
                            {{ $guestbook->created_at->format('d M Y, h:i A') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

@endsection
