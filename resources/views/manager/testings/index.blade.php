@extends('layouts.app')
@section('content')
<br>
<h1 style="color:white">View All The Testings</h1>
<br><br>
<form action="{{ route('manager.testings.search') }}" method="GET" class="row g-2 mb-3">
    <div class="col-md-3">
        <!-- <input type="text" name="product_id" class="form-control" placeholder="Product ID" value="{{ request('product_id') }}" style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400"> -->
    </div>
    <div class="col-md-3">
        <input type="text" name="testing_id" class="form-control" placeholder="Testing ID" value="{{ request('testing_id') }}" style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">
    </div>
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">Status...</option>
            <option value="Pending" @if(request('status')=='Pending') selected @endif>Pending</option>
            <option value="Completed" @if(request('status')=='Completed') selected @endif>Completed</option>
            <option value="Failed" @if(request('status')=='Failed') selected @endif>Failed</option>
        </select>
    </div>
    <div class="col-md-3">
        <button class="btn  w-100" style="background-color: white;color:#197278">Search</button>
    </div>
</form>

<table class="table table-bordered">
    <thead>
        <tr>
            <th style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">Testing ID</th>
            <th style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">Product</th>
            <th style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">Status</th>
            <th style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse($testings as $t)
        <tr>
            <td style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">{{ $t->testing_id }}</td>
            <td style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">{{ $t->product->product_id ?? 'N/A' }}</td>
            <td style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">{{ $t->status }}</td>
            <td style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">
                <a href="{{ route('manager.testings.show',$t->id) }}" class="btn btn-info btn-sm">View</a>
            </td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-center">No Testings Found</td></tr>
        @endforelse
    </tbody>
</table>
<style>
    input::placeholder{
        color:white !important;
    }
</style>
<br>
{{ $testings->links() }}
@endsection
