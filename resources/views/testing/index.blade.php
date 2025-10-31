@extends('layouts.app')
@section('content')
<br>

<form action="{{ route('admin.testings.index') }}" method="GET" class="row g-2 mb-3">
    <div class="col-md-3">
        <input type="text" name="product_id" class="form-control" placeholder="Product ID" value="{{ request('product_id') }}"  style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">
    </div>
    <div class="col-md-3">
        <input type="text" name="testing_id" class="form-control" placeholder="Testing ID" value="{{ request('testing_id') }}" style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">
    </div>
    <div class="col-md-2">
        <input type="text" name="testing_type" class="form-control" placeholder="Testing Type" value="{{ request('testing_type') }}" style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">
    </div>
    <div class="col-md-2">
        <select name="status" class="form-select">
            <option value="">Status...</option>
            <option value="pending"   @if(request('status')=='pending') selected @endif>Pending</option>
            <option value="passed"    @if(request('status')=='passed') selected @endif>Passed</option>
            <option value="failed"    @if(request('status')=='failed') selected @endif>Failed</option>
        </select>
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn  w-100" style="background: white;color: #197278;">Search</button>
    </div>
</form>

<a href="{{ route('admin.testings.create') }}" class="btn  mb-3" style="background: white;color: #197278;">Add Testing</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">Testing ID</th>
            <th style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">Product ID</th>
            <th style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">Type</th>
            <th style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">Status</th>
            <th style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">Tested By</th>
            <th style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($testings as $test)
            <tr>
                <td style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">
                    {{ $test->testing_id }}
                    <span class="badge bg-info text-dark">Auto</span>
                </td>
                <td style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">{{ $test->product->product_id ?? $test->product_id }}</td>
                <td style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">{{ $test->testing_type }}</td>
                <td style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">{{ ucfirst($test->status) }}</td>
                <td style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">{{ $test->tested_by ?? '-' }}</td>

                <td style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">
                    <a href="{{ route('admin.testings.show', $test->id) }}" class="btn btn-info btn-sm">View</a>
                    <a href="{{ route('admin.testings.edit', $test->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.testings.destroy', $test->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center">No records found</td></tr>
        @endforelse
    </tbody>
</table>
<style>
      input::placeholder {
        color: white !important;
        opacity: 0.8; /* optional: makes it softer */
    }
</style>

{{ $testings->withQueryString()->links() }}
@endsection
