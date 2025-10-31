@extends('layouts.app')
@section('content')
<div class="container">
    <h2 style="color:white;font-weight:400">PRODUCT DETAILS</h2>
    <br>
    <table class="table table-bordered" >
        <tr>
            <th style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">ID</th>
            <td style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">{{ $product->id }}</td>
        </tr>
        <tr>
            <th style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">Product ID</th>
            <td style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">
                {{ $product->product_id }}
                <span class="badge bg-info text-dark">System Generated</span>
            </td>
        </tr>
        <tr>
            <th style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">Product Code</th>
            <td style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">{{ $product->product_code }}</td>
        </tr>
        <tr>
            <th style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">Type</th>
            <td style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">{{ $product->product_type }}</td>
        </tr>
        <tr>
            <th style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">Revision</th>
            <td style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">{{ $product->revision }}</td>
        </tr>
        <tr>
            <th style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">Description</th>
            <td style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">{{ $product->description }}</td>
        </tr>
        <tr>
            <th style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">Created At</th>
            <td style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">{{ $product->created_at->format('d M Y, h:i A') }}</td>
        </tr>
        <tr>
            <th style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">Last Updated</th>
            <td style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">{{ $product->updated_at->format('d M Y, h:i A') }}</td>
        </tr>
    </table>

    <h3 class="mt-4" style="color:white;font-weight:400">RELATED TESTINGS</h3>
    <br>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">Testing ID</th>
                <th style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">Testing Type</th>
                <th style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">Status</th>
                <th style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">Tested By</th>
                <th style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($product->testings as $test)
                <tr>
                    <td style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">{{ $test->testing_id }}</td>
                    <td style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">{{ $test->testing_type }}</td>
                    <td style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">{{ $test->status }}</td>
                    <td style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">{{ $test->tested_by }}</td>
                    <td style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">
                        <a href="{{ route('admin.testings.show', $test->id) }}" class="btn btn-info btn-sm">View</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">
                        No testings found for this product
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <a href="{{ route('admin.products.index') }}" class="btn " style="background: white;color:#197278">Back</a>
    <a href="{{ route('admin.products.edit', $product->id) }}" class="btn"  style="background: white;color:#197278">Edit</a>
</div>

<br><br>
@endsection
