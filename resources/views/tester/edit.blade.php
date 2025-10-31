@extends('layouts.app')
@section('content')

<br><br><br>
<form action="{{ route('tester.testings.update', $testing->id) }}" method="POST">

    @csrf
    @method('PUT')

    <select name="status" class="form-select">
        <option value="pending" @if($testing->status=='pending') selected @endif>Pending</option>
        <option value="passed" @if($testing->status=='passed') selected @endif>Passed</option>
        <option value="failed" @if($testing->status=='failed') selected @endif>Failed</option>
    </select>
    <br>
    <input type="text" name="result" class="form-control" value="{{ $testing->result }}" placeholder="write results" style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">
    <br>
    <textarea name="remarks" placeholder="add remarks" class="form-control" style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">{{ $testing->remarks }}</textarea>
    <br>

    <button type="submit" class="btn" style="background: white;color:#197278;">Update</button>
</form>
<style>
    input::placeholder {
        color: white !important;
        opacity: 0.8;
        /* optional: makes it softer */
    }

    textarea::placeholder {
        color: white !important;
        opacity: 0.8;
        /* optional: makes it softer */
    }
</style>
@endsection