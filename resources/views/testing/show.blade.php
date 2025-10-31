@extends('layouts.app')
@section('content')
<br>
<div class="container">
    <h2 style="color:white;font-weight:400">TESTING DETAILS</h2>
    <br>
    <table class="table table-bordered">
        <tr><th style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">Testing ID</th><td style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">{{ $testing->testing_id }}</td></tr>
        <tr><th style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">Product</th><td style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">{{ $testing->product->product_id ?? 'N/A' }}</td></tr>
        <tr><th style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">Status</th><td style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">{{ ucfirst($testing->status) }}</td></tr>
        <tr><th style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">Remarks</th><td style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">{{ $testing->remarks ?? 'Pending' }}</td></tr>
        <tr><th style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">Result</th><td style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">{{ $testing->status ?? 'Pending' }}</td></tr>
    </table>

    <!-- Admin Actions -->
   @if(strtolower($testing->status) === 'failed')
    <form method="POST" action="{{ route('admin.testings.remake', $testing->id) }}">
        @csrf
        <button type="submit" class="btn btn-warning">Send for Remake</button>
    </form>
@endif

@if(strtolower($testing->status) === 'passed')
    <form method="POST" action="{{ route('admin.testings.sendToCPRI', $testing->id) }}">
        @csrf
        <button type="submit" class="btn btn-info">Send to CPRI</button>
    </form>
@endif

    <a href="{{ route('admin.testings.index') }}" class="btn" style="background: white;color:#197278">Back</a>
    <a href="{{ route('admin.testings.edit', $testing->id) }}" class="btn" style="background: white;color:#197278">Edit</a> 
</div>
<br>
@endsection


  

