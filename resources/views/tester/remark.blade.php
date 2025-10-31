@extends('layouts.app')

@section('content')
<br>
<div class="container mt-4">
    <h3 style="color:white;font-weight:400">Add Remark for Testing ID: {{ $testing_id }}</h3>
    <br>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('tester.remarks.store') }}" method="POST">
        @csrf
      <input type="hidden" name="testing_id" value="{{ $testing_id }}" style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">

        <div class="mb-3">
            <label style="color:white">Criteria</label>
            <input type="text" name="criteria" class="form-control" required style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">
        </div>

        <div class="mb-3">
            <label style="color:white">Expected Output</label>
            <input type="text" name="expected_output" class="form-control" required style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">
        </div>

        <div class="mb-3">
            <label style="color:white">Actual Output</label>
            <input type="text" name="actual_output" class="form-control" required style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">
        </div>

        <button type="submit" class="btn " style="background: white;color:#197278">Add Remark</button>
    </form>
</div>
<br>
@endsection
