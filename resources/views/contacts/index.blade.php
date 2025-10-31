@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2 style="color:white">Contact Messages</h2>
    <br><br>
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">ID</th>
                <th style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">Name</th>
                <th style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">Email</th>
                <th style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">Message</th>
                <th style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">Received At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($contacts as $contact)
            <tr>
                <td style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">{{ $loop->iteration }}</td>
                <td style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">{{ $contact->name }}</td>
                <td style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">{{ $contact->email }}</td>
                <td style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">{{ $contact->message }}</td>
                <td style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">{{ $contact->created_at->format('d M Y h:i A') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection





