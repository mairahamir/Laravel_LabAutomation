@extends('layouts.app')
@section('content')

<br><br>
<form action="{{ route('admin.products.index') }}" method="GET" class="row g-2 mb-3">
    <div class="col-md-2"><input type="text" name="product_id" class="form-control" placeholder="Product ID" value="{{ request('product_id') }}" style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400"></div>
    <div class="col-md-2"><input type="text" name="product_code" class="form-control" placeholder="Product Code" value="{{ request('product_code') }}" style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400"></div>
    <div class="col-md-3"><input type="text" name="product_type" class="form-control" placeholder="Product Type" value="{{ request('product_type') }}" style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400"></div>
    <div class="col-md-2"><input type="text" name="revision" class="form-control" placeholder="Revision" value="{{ request('revision') }}" style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400"></div>
    <div class="col-md-3"><button type="submit" class="btn w-100" style="background: white;color:#197278">Search</button></div>
</form>

<a href="{{ route('admin.products.create') }}" class="btn mb-3" style="background: white;color: #197278;">Add Product</a>

<table class="table table-bordered" >
    <thead>
        <tr>
            <th style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">ID</th>
            <th style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">Product ID</th>
            <th style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">Code</th>
            <th style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">Type</th>
            <th style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">Revision</th>
            <th style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">Description</th>
            <th style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($products as $product)
            <tr>
                <td style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">{{ $product->id }}</td>
                <td style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">{{ $product->product_id }}</td>
                <td style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">{{ $product->product_code }}</td>
                <td style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">{{ $product->product_type }}</td>
                <td style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">{{ $product->revision }}</td>
                <td style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">{{ Str::limit($product->description, 40) }}</td>
                <td style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">
                    <a href="{{ route('admin.products.show', $product->id) }}" class="btn btn-info btn-sm">View</a>
                    <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" style="display:inline;">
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

{{ $products->withQueryString()->links() }}
<style>
    input::placeholder {
        color: white !important;
        opacity: 0.8; /* optional: makes it softer */
    }
</style>
@endsection
