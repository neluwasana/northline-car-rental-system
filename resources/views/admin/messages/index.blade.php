@extends('admin.layout')

@section('title', 'Contact messages')

@section('content')
    <div class="admin-title-row">
        <div>
            <p class="eyebrow">CUSTOMER CONTACT</p>
            <h1>Contact messages</h1>
            <p class="admin-muted">Messages sent from the website contact form.</p>
        </div>
        <a class="btn btn-outline-dark" href="{{ route('admin.vehicles.index') }}">Manage vehicles</a>
    </div>

    @if ($messages->isEmpty())
        <div class="admin-empty">No contact messages yet.</div>
    @else
        <div class="admin-table-wrap">
            <table class="table admin-table admin-messages-table align-middle">
                <thead>
                    <tr><th scope="col">Received</th><th scope="col">Name and contact</th><th scope="col">Message</th></tr>
                </thead>
                <tbody>
                    @foreach ($messages as $message)
                        <tr>
                            <td>{{ $message->created_at->format('M j, Y g:i A') }}</td>
                            <td>
                                <strong>{{ $message->name }}</strong><br>
                                <a href="mailto:{{ $message->email }}">{{ $message->email }}</a><br>
                                <a href="tel:{{ $message->phone }}">{{ $message->phone }}</a>
                            </td>
                            <td><div class="admin-message-copy">{{ $message->message }}</div></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $messages->onEachSide(1)->links('pagination::bootstrap-5') }}
    @endif
@endsection
