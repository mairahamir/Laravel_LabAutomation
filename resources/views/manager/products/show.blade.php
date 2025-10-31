@extends('layouts.app')
@section('content')
<br>
<!-- table -->
<table class="table table-bordered">
    <tr><th style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">Product ID</th><td style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">{{ $product->product_id }}</td></tr>
    <tr><th style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">Type</th><td style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">{{ $product->product_type }}</td></tr>
    <tr><th style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">Revision</th><td style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">{{ $product->revision ?? 'N/A' }}</td></tr>
</table>

<h4 style="color:white">Related Testings</h4>
<ul>
    @forelse($product->testings as $t)
        <li style="color:white">{{ $t->testing_id }} - {{ $t->status }}</li>
    @empty
        <li style="color:white">No testings yet</li>
    @endforelse
</ul>

<a href="{{ route('manager.products.index') }}" class="btn " style="background: white;color:#197278">Back</a>
<br>
@endsection
