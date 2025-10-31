@extends('layouts.app')
@section('content')
<br>
<h2 style="color:white">Testing Details</h2>
<br>
<table class="table table-bordered">
    <tr><th style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">Testing ID</th><td style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">{{ $testing->testing_id }}</td></tr>
    <tr><th style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">Product</th><td style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">{{ $testing->product->product_id ?? 'N/A' }}</td></tr>
    <tr><th style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">Status</th><td style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">{{ $testing->status }}</td></tr>
    <tr><th style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">Remarks</th><td style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">{{ $testing->remarks }}</td></tr>
    <tr><th style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">Tested By</th><td style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">{{ $testing->tested_by }}</td></tr>
</table>
<a href="{{ route('manager.testings.index') }}" class="btn"  style="background-color: white;color:#197278">Back</a>
@endsection
