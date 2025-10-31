@extends('layouts.app')
@section('content')
<br>
<div class="container">
    <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
        @csrf @method('PUT')
        <div class="mb-3"><label style="color:white">Name</label><input type="text" name="name" class="form-control" value="{{ $user->name }}" required style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400"></div>
        <div class="mb-3"><label style="color:white">Email</label><input type="email" name="email" class="form-control" value="{{ $user->email }}" required style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400"></div>
        <div class="mb-3"><label style="color:white">New Password (leave blank if not changing)</label><input type="password" name="password" class="form-control" style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400"></div>
        <div class="mb-3"><label style="color:white">Confirm Password</label><input type="password" name="password_confirmation" class="form-control" style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400"></div>
        <div class="mb-3">
            <label style="color:white">Role</label>
            <select name="role" class="form-control" required>
                <option value="admin" @if($user->role=='admin') selected @endif>Admin</option>
                <option value="manager" @if($user->role=='manager') selected @endif>Manager</option>
                <option value="tester" @if($user->role=='tester') selected @endif>Tester</option>
            </select>
        </div>
        <button class="btn" style="background: white;color:#197278;">Update</button>
    </form>
</div>
@endsection
