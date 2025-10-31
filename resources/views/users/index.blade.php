@extends('layouts.app')
@section('content')
<br>
<div class="container">
    <h2 style="color:white;font-weight:400">MANAGE USERS</h2>
    <br>
    <a href="{{ route('admin.users.create') }}" class="btn mb-3" style="background: white;color:#197278">Add User</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">Name</th>
                <th style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">Email</th>
                <th style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">Role</th>
                <th style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $u)
                <tr>
                    <td style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">{{ $u->name }}</td>
                    <td style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">{{ $u->email }}</td>
                    <td style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400"><span class="badge bg-info text-dark">{{ ucfirst($u->role) }}</span></td>
                    <td style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">
                        <a href="{{ route('admin.users.edit', $u->id) }}" class="btn btn-sm" style="background-color: white;color:#197278">Edit</a>
                        <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm" onclick="return confirm('Delete this user?')" style="background-color: white;color:#197278">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center">No users found</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $users->links() }}
</div>
@endsection
