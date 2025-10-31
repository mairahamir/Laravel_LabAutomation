@extends('layouts.app')
@section('content')
<br>
<div class="container">
    <br>
    <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf
        <div class="mb-3"><label style="color:white">Name</label><input type="text" name="name" class="form-control" required  style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400"></div>
        <div class="mb-3"><label style="color:white">Email</label><input type="email" name="email" class="form-control" required style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400"></div>
        <div class="mb-3"><label style="color:white">Password</label><input type="password" name="password" class="form-control" required style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400"></div>
        <div class="mb-3"><label style="color:white">Confirm Password</label><input type="password" name="password_confirmation" class="form-control" required style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400"></div>
        <div class="mb-3">
            <label style="color:white">Role</label>
            <select name="role" class="form-control" required>
                <option value="manager">Manager</option>
                <option value="tester">Tester</option>
                <option value="admin">Admin</option>
            </select>
        </div>
        <button class="btn" style="background: white;color:#197278">Save</button>
    </form>
</div>
<style>
      input::placeholder {
        color: white !important;
        opacity: 0.8; /* optional: makes it softer */
    }
</style>
@endsection
